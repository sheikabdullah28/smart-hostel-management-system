import os

BASE_DIR = os.path.abspath(os.path.dirname(__file__))
SECRET_KEY = os.environ.get('SECRET_KEY', 'smart-hostel-secret-key')
UPLOAD_FOLDER = os.path.join(BASE_DIR, 'uploads')
os.makedirs(UPLOAD_FOLDER, exist_ok=True)

MYSQL_HOST = 'localhost'
MYSQL_USER = 'root'
MYSQL_PASSWORD = ''   # XAMPP default empty password
MYSQL_DATABASE = 'smart_hostel'
USE_MYSQL = os.environ.get('USE_MYSQL', '').lower() in {'1', 'true', 'yes'}