import unittest
import uuid

from app import app


class HostelAppTests(unittest.TestCase):
    def setUp(self):
        self.client = app.test_client()

    def test_home_page(self):
        response = self.client.get('/')
        self.assertEqual(response.status_code, 200)

    def test_login_page(self):
        response = self.client.get('/login')
        self.assertEqual(response.status_code, 200)

    def test_customer_login(self):
        response = self.client.post('/login', data={'role': 'customer', 'username': 'customer@example.com', 'password': 'customer123'})
        self.assertEqual(response.status_code, 302)
        self.assertEqual(response.headers['Location'], '/dashboard')

    def test_register_flow_redirects_to_login(self):
        response = self.client.post('/register', data={
            'full_name': 'Test Student',
            'email': f'teststudent-{uuid.uuid4().hex[:8]}@example.com',
            'phone': '1234567890',
            'password': 'secret123',
            'course': 'BCA',
            'department': 'Computer Science',
            'address': 'Test Address',
            'gender': 'Female',
        })
        self.assertEqual(response.status_code, 302)
        self.assertEqual(response.headers['Location'], '/login')

    def test_profile_requires_login(self):
        response = self.client.get('/profile')
        self.assertEqual(response.status_code, 302)

    def test_forgot_password_page(self):
        response = self.client.get('/forgot-password')
        self.assertEqual(response.status_code, 200)

    def test_my_room_requires_login(self):
        response = self.client.get('/my-room')
        self.assertEqual(response.status_code, 302)

    def test_reports_requires_admin(self):
        response = self.client.get('/admin/reports')
        self.assertEqual(response.status_code, 302)

    def test_settings_requires_login(self):
        response = self.client.get('/settings')
        self.assertEqual(response.status_code, 302)

    def test_receipt_download_requires_login(self):
        response = self.client.get('/receipt')
        self.assertEqual(response.status_code, 302)

    def test_admin_search_page_requires_admin(self):
        response = self.client.get('/admin/search')
        self.assertEqual(response.status_code, 302)

    def test_admin_pdf_export_requires_admin(self):
        response = self.client.get('/admin/export-pdf')
        self.assertEqual(response.status_code, 302)


if __name__ == '__main__':
    unittest.main()
