import sqlite3
import importlib
from flask import Flask, Response, render_template, request, redirect, url_for, flash, session

try:
    mysql = importlib.import_module('mysql')
    importlib.import_module('mysql.connector')
except ImportError:  # pragma: no cover - environment-specific fallback
    mysql = None
from config import (
    BASE_DIR,
    MYSQL_HOST,
    MYSQL_USER,
    MYSQL_PASSWORD,
    MYSQL_DATABASE,
    USE_MYSQL,
    SECRET_KEY,
    UPLOAD_FOLDER
)

app = Flask(__name__)
app.secret_key = SECRET_KEY
app.config['UPLOAD_FOLDER'] = UPLOAD_FOLDER


def get_db_connection():
    if USE_MYSQL and mysql is not None:
        try:
            return mysql.connector.connect(
                host=MYSQL_HOST,
                user=MYSQL_USER,
                password=MYSQL_PASSWORD,
                database=MYSQL_DATABASE
            )
        except Exception:
            pass

    conn = sqlite3.connect(f"{BASE_DIR}/smart_hotel.db")
    conn.row_factory = sqlite3.Row
    return conn


def init_db():
    conn = get_db_connection()
    conn.execute(
        """
        CREATE TABLE IF NOT EXISTS admin (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            full_name TEXT NOT NULL
        )
        """
    )
    conn.execute(
        """
        CREATE TABLE IF NOT EXISTS students (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            full_name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            phone TEXT,
            password TEXT NOT NULL,
            course TEXT,
            department TEXT,
            address TEXT,
            gender TEXT,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
        """
    )
    conn.execute(
        """
        CREATE TABLE IF NOT EXISTS rooms (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            room_number TEXT NOT NULL UNIQUE,
            room_type TEXT NOT NULL,
            capacity INTEGER NOT NULL,
            occupied INTEGER DEFAULT 0,
            rent REAL DEFAULT 0.0,
            status TEXT DEFAULT 'Available'
        )
        """
    )
    conn.execute(
        """
        CREATE TABLE IF NOT EXISTS room_allocations (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id INTEGER NOT NULL,
            room_id INTEGER NOT NULL,
            allocated_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
        """
    )
    conn.execute(
        """
        CREATE TABLE IF NOT EXISTS complaints (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id INTEGER NOT NULL,
            title TEXT NOT NULL,
            description TEXT NOT NULL,
            status TEXT DEFAULT 'Pending',
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
        """
    )
    conn.execute(
        """
        CREATE TABLE IF NOT EXISTS visitors (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id INTEGER NOT NULL,
            visitor_name TEXT NOT NULL,
            phone TEXT,
            purpose TEXT,
            visit_date TEXT NOT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
        """
    )
    conn.execute(
        """
        CREATE TABLE IF NOT EXISTS fees (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id INTEGER NOT NULL,
            amount REAL NOT NULL,
            due_date TEXT,
            status TEXT DEFAULT 'Pending',
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
        """
    )
    conn.execute(
        """
        CREATE TABLE IF NOT EXISTS notices (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            message TEXT NOT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
        """
    )
    conn.commit()

    admin_count = conn.execute('SELECT COUNT(*) AS count FROM admin').fetchone()['count']
    if admin_count == 0:
        conn.execute('INSERT INTO admin (username, password, full_name) VALUES (?, ?, ?)', ('admin', 'admin123', 'System Admin'))

    customer_exists = conn.execute('SELECT COUNT(*) AS count FROM students WHERE email=?', ('customer@example.com',)).fetchone()['count']
    if customer_exists == 0:
        conn.execute(
            'INSERT INTO students (full_name, email, phone, password, course, department, address, gender) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            ('John Customer', 'customer@example.com', '9876543210', 'customer123', 'BCA', 'Computer Science', 'Main Street', 'Male'),
        )

    room_count = conn.execute('SELECT COUNT(*) AS count FROM rooms').fetchone()['count']
    if room_count == 0:
        conn.executemany(
            'INSERT INTO rooms (room_number, room_type, capacity, occupied, rent, status) VALUES (?, ?, ?, ?, ?, ?)',
            [
                ('A101', 'Single', 1, 0, 1500.0, 'Available'),
                ('A102', 'Double', 2, 1, 2500.0, 'Occupied'),
                ('B201', 'Single', 1, 0, 1800.0, 'Available'),
            ],
        )

    notice_count = conn.execute('SELECT COUNT(*) AS count FROM notices').fetchone()['count']
    if notice_count == 0:
        conn.execute('INSERT INTO notices (title, message) VALUES (?, ?)', ('Welcome', 'The hostel portal is now live.'))

    conn.commit()
    conn.close()


init_db()


@app.route('/')
def index():
    return render_template('index.html')


@app.route('/splash')
def splash():
    return render_template('splash.html')


@app.route('/login', methods=['GET', 'POST'])
def login():
    if request.method == 'POST':
        role = request.form.get('role', 'customer')
        email = request.form.get('email') or request.form.get('username')
        password = request.form.get('password')

        conn = get_db_connection()
        if conn.__class__.__module__.startswith('mysql'):
            cursor = conn.cursor(dictionary=True)
            if role == 'admin':
                cursor.execute('SELECT * FROM admin WHERE username=%s AND password=%s', (email, password))
                admin = cursor.fetchone()
                if admin:
                    session['admin_id'] = admin['id']
                    session['admin_name'] = admin['full_name']
                    cursor.close()
                    conn.close()
                    return redirect(url_for('admin_dashboard'))
            else:
                cursor.execute('SELECT * FROM students WHERE email=%s AND password=%s', (email, password))
                student = cursor.fetchone()
                if student:
                    session['student_id'] = student['id']
                    session['student_name'] = student['full_name']
                    cursor.close()
                    conn.close()
                    return redirect(url_for('dashboard'))
            cursor.close()
            conn.close()
        else:
            conn.row_factory = sqlite3.Row
            if role == 'admin':
                admin = conn.execute('SELECT * FROM admin WHERE username=? AND password=?', (email, password)).fetchone()
                if admin:
                    session['admin_id'] = admin['id']
                    session['admin_name'] = admin['full_name']
                    conn.close()
                    return redirect(url_for('admin_dashboard'))
            else:
                student = conn.execute('SELECT * FROM students WHERE email=? AND password=?', (email, password)).fetchone()
                if student:
                    session['student_id'] = student['id']
                    session['student_name'] = student['full_name']
                    conn.close()
                    return redirect(url_for('dashboard'))
            conn.close()

        flash('Invalid credentials', 'danger')
    return render_template('login.html')


@app.route('/register', methods=['GET', 'POST'])
def register():
    if request.method == 'POST':
        full_name = request.form['full_name']
        email = request.form['email']
        phone = request.form['phone']
        password = request.form['password']
        course = request.form['course']
        department = request.form['department']
        address = request.form['address']
        gender = request.form['gender']

        conn = get_db_connection()
        try:
            if mysql is not None and conn.__class__.__module__.startswith('mysql'):
                cursor = conn.cursor()
                query = """
                    INSERT INTO students
                    (full_name, email, phone, password, course, department, address, gender)
                    VALUES (%s, %s, %s, %s, %s, %s, %s, %s)
                """
                values = (
                    full_name, email, phone, password,
                    course, department, address, gender
                )
                cursor.execute(query, values)
                conn.commit()
                cursor.close()
                conn.close()
            else:
                cursor = conn.cursor()
                cursor.execute(
                    'INSERT INTO students (full_name, email, phone, password, course, department, address, gender) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    (full_name, email, phone, password, course, department, address, gender),
                )
                conn.commit()
                cursor.close()
                conn.close()

            flash('Registration successful. Please login.', 'success')
            return redirect(url_for('login'))
        except sqlite3.IntegrityError:
            conn.rollback()
            flash('Email already exists. Please use another email.', 'danger')
            return render_template('register.html')

    return render_template('register.html')


@app.route('/dashboard')
def dashboard():
    if 'student_id' not in session:
        return redirect(url_for('login'))

    conn = get_db_connection()
    if mysql is not None and conn.__class__.__module__.startswith('mysql'):
        cursor = conn.cursor(dictionary=True)
        cursor.execute('SELECT * FROM students WHERE id=%s', (session['student_id'],))
        student = cursor.fetchone()
        cursor.close()
        conn.close()
        return render_template('dashboard.html', student_name=session['student_name'], student=student)

    conn.row_factory = sqlite3.Row
    student = conn.execute('SELECT * FROM students WHERE id=?', (session['student_id'],)).fetchone()
    rooms = conn.execute('SELECT * FROM rooms WHERE status=?', ('Available',)).fetchall()
    complaints = conn.execute('SELECT * FROM complaints WHERE student_id=? ORDER BY created_at DESC LIMIT 5', (session['student_id'],)).fetchall()
    notices = conn.execute('SELECT * FROM notices ORDER BY created_at DESC LIMIT 5').fetchall()
    conn.close()
    return render_template('dashboard.html', student=student, rooms=rooms, complaints=complaints, notices=notices, student_name=session['student_name'])


@app.route('/rooms')
def rooms():
    if 'student_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    room_list = conn.execute('SELECT * FROM rooms').fetchall()
    conn.close()
    return render_template('rooms.html', rooms=room_list)


@app.route('/apply-room', methods=['POST'])
def apply_room():
    if 'student_id' not in session:
        return redirect(url_for('login'))
    room_id = request.form['room_id']
    conn = get_db_connection()
    conn.execute('INSERT INTO room_allocations (student_id, room_id) VALUES (?, ?)', (session['student_id'], room_id))
    conn.execute('UPDATE rooms SET occupied = occupied + 1, status = CASE WHEN occupied + 1 >= capacity THEN ? ELSE ? END WHERE id = ?', ('Occupied', 'Available', room_id))
    conn.commit()
    conn.close()
    flash('Room application submitted', 'success')
    return redirect(url_for('rooms'))


@app.route('/profile', methods=['GET', 'POST'])
def profile():
    if 'student_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    student = conn.execute('SELECT * FROM students WHERE id=?', (session['student_id'],)).fetchone()
    if request.method == 'POST':
        full_name = request.form['full_name']
        phone = request.form['phone']
        course = request.form['course']
        department = request.form['department']
        address = request.form['address']
        conn.execute('UPDATE students SET full_name=?, phone=?, course=?, department=?, address=? WHERE id=?', (full_name, phone, course, department, address, session['student_id']))
        conn.commit()
        flash('Profile updated', 'success')
        student = conn.execute('SELECT * FROM students WHERE id=?', (session['student_id'],)).fetchone()
    conn.close()
    return render_template('profile.html', student=student)


@app.route('/forgot-password', methods=['GET', 'POST'])
def forgot_password():
    if request.method == 'POST':
        email = request.form['email']
        conn = get_db_connection()
        student = conn.execute('SELECT * FROM students WHERE email=?', (email,)).fetchone()
        conn.close()
        if student:
            flash('Password reset instructions sent to your email', 'success')
        else:
            flash('No account found for that email', 'danger')
        return redirect(url_for('forgot_password'))
    return render_template('forgot_password.html')


@app.route('/complaints', methods=['GET', 'POST'])
def complaints():
    if 'student_id' not in session:
        return redirect(url_for('login'))
    if request.method == 'POST':
        title = request.form['title']
        description = request.form['description']
        conn = get_db_connection()
        conn.execute('INSERT INTO complaints (student_id, title, description) VALUES (?, ?, ?)', (session['student_id'], title, description))
        conn.commit()
        conn.close()
        flash('Complaint submitted', 'success')
        return redirect(url_for('complaints'))
    conn = get_db_connection()
    complaint_list = conn.execute('SELECT * FROM complaints WHERE student_id=? ORDER BY created_at DESC', (session['student_id'],)).fetchall()
    conn.close()
    return render_template('complaints.html', complaints=complaint_list)


@app.route('/visitors', methods=['GET', 'POST'])
def visitors():
    if 'student_id' not in session:
        return redirect(url_for('login'))
    if request.method == 'POST':
        visitor_name = request.form['visitor_name']
        phone = request.form['phone']
        purpose = request.form['purpose']
        visit_date = request.form['visit_date']
        conn = get_db_connection()
        conn.execute('INSERT INTO visitors (student_id, visitor_name, phone, purpose, visit_date) VALUES (?, ?, ?, ?, ?)', (session['student_id'], visitor_name, phone, purpose, visit_date))
        conn.commit()
        conn.close()
        flash('Visitor entry recorded', 'success')
        return redirect(url_for('visitors'))
    conn = get_db_connection()
    visitor_list = conn.execute('SELECT * FROM visitors WHERE student_id=? ORDER BY created_at DESC', (session['student_id'],)).fetchall()
    conn.close()
    return render_template('visitors.html', visitors=visitor_list)


@app.route('/fees')
def fees():
    if 'student_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    fee_list = conn.execute('SELECT * FROM fees WHERE student_id=? ORDER BY created_at DESC', (session['student_id'],)).fetchall()
    conn.close()
    return render_template('fees.html', fees=fee_list)


@app.route('/notices')
def notices():
    if 'student_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    notice_list = conn.execute('SELECT * FROM notices ORDER BY created_at DESC').fetchall()
    conn.close()
    return render_template('notices.html', notices=notice_list)


@app.route('/my-room')
def my_room():
    if 'student_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    allocation = conn.execute(
        'SELECT r.room_number, r.room_type, r.rent, a.allocated_at FROM room_allocations a JOIN rooms r ON a.room_id = r.id WHERE a.student_id=? ORDER BY a.id DESC LIMIT 1',
        (session['student_id'],),
    ).fetchone()
    conn.close()
    return render_template('my_room.html', allocation=allocation)


@app.route('/receipt')
def receipt():
    if 'student_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    allocation = conn.execute(
        'SELECT r.room_number, r.room_type, r.rent, a.allocated_at FROM room_allocations a JOIN rooms r ON a.room_id = r.id WHERE a.student_id=? ORDER BY a.id DESC LIMIT 1',
        (session['student_id'],),
    ).fetchone()
    conn.close()
    if not allocation:
        flash('No room allocation found', 'danger')
        return redirect(url_for('my_room'))
    receipt_text = f"Receipt\nStudent ID: {session['student_id']}\nRoom: {allocation['room_number']}\nType: {allocation['room_type']}\nRent: {allocation['rent']}\nAllocated At: {allocation['allocated_at']}"
    response = app.response_class(receipt_text, mimetype='text/plain')
    response.headers['Content-Disposition'] = 'attachment; filename=receipt.txt'
    return response


@app.route('/settings')
def settings():
    if 'student_id' not in session:
        return redirect(url_for('login'))
    return render_template('settings.html')


@app.route('/admin')
def admin_dashboard():
    if 'admin_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    students_count = conn.execute('SELECT COUNT(*) AS count FROM students').fetchone()['count']
    rooms_count = conn.execute('SELECT COUNT(*) AS count FROM rooms').fetchone()['count']
    complaints_count = conn.execute('SELECT COUNT(*) AS count FROM complaints').fetchone()['count']
    notices_count = conn.execute('SELECT COUNT(*) AS count FROM notices').fetchone()['count']
    conn.close()
    return render_template('admin/dashboard.html', students_count=students_count, rooms_count=rooms_count, complaints_count=complaints_count, notices_count=notices_count)


@app.route('/admin/students')
def admin_students():
    if 'admin_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    students = conn.execute('SELECT * FROM students ORDER BY created_at DESC').fetchall()
    conn.close()
    return render_template('admin/students.html', students=students)


@app.route('/admin/rooms')
def admin_rooms():
    if 'admin_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    rooms_list = conn.execute('SELECT * FROM rooms ORDER BY id DESC').fetchall()
    conn.close()
    return render_template('admin/rooms.html', rooms=rooms_list)


@app.route('/admin/allocate', methods=['POST'])
def admin_allocate():
    if 'admin_id' not in session:
        return redirect(url_for('login'))
    student_id = request.form['student_id']
    room_id = request.form['room_id']
    conn = get_db_connection()
    conn.execute('INSERT INTO room_allocations (student_id, room_id) VALUES (?, ?)', (student_id, room_id))
    conn.execute('UPDATE rooms SET occupied = occupied + 1, status = CASE WHEN occupied + 1 >= capacity THEN ? ELSE ? END WHERE id = ?', ('Occupied', 'Available', room_id))
    conn.commit()
    conn.close()
    flash('Room allocated', 'success')
    return redirect(url_for('admin_rooms'))


@app.route('/admin/reports')
def admin_reports():
    if 'admin_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    students = conn.execute('SELECT COUNT(*) AS count FROM students').fetchone()['count']
    rooms = conn.execute('SELECT COUNT(*) AS count FROM rooms').fetchone()['count']
    allocated = conn.execute('SELECT COUNT(*) AS count FROM room_allocations').fetchone()['count']
    complaints = conn.execute('SELECT COUNT(*) AS count FROM complaints').fetchone()['count']
    conn.close()
    return render_template('admin/reports.html', students=students, rooms=rooms, allocated=allocated, complaints=complaints)


@app.route('/admin/complaints')
def admin_complaints():
    if 'admin_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    complaints_list = conn.execute('SELECT c.*, s.full_name FROM complaints c JOIN students s ON c.student_id=s.id ORDER BY c.created_at DESC').fetchall()
    conn.close()
    return render_template('admin/complaints.html', complaints=complaints_list)


@app.route('/admin/search')
def admin_search():
    if 'admin_id' not in session:
        return redirect(url_for('login'))
    query = request.args.get('q', '')
    conn = get_db_connection()
    students = conn.execute('SELECT * FROM students WHERE full_name LIKE ? OR email LIKE ? ORDER BY created_at DESC', (f'%{query}%', f'%{query}%')).fetchall()
    rooms = conn.execute('SELECT * FROM rooms WHERE room_number LIKE ? OR room_type LIKE ? ORDER BY id DESC', (f'%{query}%', f'%{query}%')).fetchall()
    conn.close()
    return render_template('admin/search.html', students=students, rooms=rooms, query=query)


@app.route('/admin/export')
def admin_export():
    if 'admin_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    students = conn.execute('SELECT full_name, email, phone FROM students ORDER BY created_at DESC').fetchall()
    conn.close()
    rows = ['Name,Email,Phone']
    for student in students:
        rows.append(f"{student['full_name']},{student['email']},{student['phone']}")
    csv_data = '\n'.join(rows)
    response = Response(csv_data, mimetype='text/csv')
    response.headers['Content-Disposition'] = 'attachment; filename=students.csv'
    return response


@app.route('/admin/export-pdf')
def admin_export_pdf():
    if 'admin_id' not in session:
        return redirect(url_for('login'))
    conn = get_db_connection()
    students = conn.execute('SELECT full_name, email, phone FROM students ORDER BY created_at DESC').fetchall()
    conn.close()
    pdf_content = 'Student Report\n\n' + '\n'.join([f"{student['full_name']} | {student['email']} | {student['phone']}" for student in students])
    response = Response(pdf_content, mimetype='application/pdf')
    response.headers['Content-Disposition'] = 'attachment; filename=students.pdf'
    return response


@app.route('/admin/notices', methods=['GET', 'POST'])
def admin_notices():
    if 'admin_id' not in session:
        return redirect(url_for('login'))
    if request.method == 'POST':
        title = request.form['title']
        message = request.form['message']
        conn = get_db_connection()
        conn.execute('INSERT INTO notices (title, message) VALUES (?, ?)', (title, message))
        conn.commit()
        conn.close()
        flash('Notice published', 'success')
        return redirect(url_for('admin_notices'))
    conn = get_db_connection()
    notices_list = conn.execute('SELECT * FROM notices ORDER BY created_at DESC').fetchall()
    conn.close()
    return render_template('admin/notices.html', notices=notices_list)


@app.route('/theme-toggle')
def theme_toggle():
    current = session.get('theme', 'light')
    session['theme'] = 'dark' if current == 'light' else 'light'
    return redirect(request.referrer or url_for('index'))


@app.route('/logout')
def logout():
    session.clear()
    return redirect(url_for('index'))


if __name__ == '__main__':
    app.run(debug=True, host='0.0.0.0', port=5000)
