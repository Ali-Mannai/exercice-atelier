from django.test import TestCase, Client
from unittest.mock import patch, Mock

class AteliersEndpointTests(TestCase):
    def setUp(self):
        self.client = Client()

    @patch('participants.services.requests.get')
    def test_ateliers_returns_json_when_remote_returns_json(self, mock_get):
        mock_resp = Mock()
        mock_resp.status_code = 200
        mock_resp.content = b'[{"id":1,"title":"Atelier 1"}]'
        mock_resp.headers = {'Content-Type': 'application/json'}
        mock_resp.json.return_value = [{"id":1,"title":"Atelier 1"}]
        mock_get.return_value = mock_resp

        resp = self.client.get('/api/participants/ateliers/')
        self.assertEqual(resp.status_code, 200)
        self.assertEqual(resp.json(), [{"id":1,"title":"Atelier 1"}])

    @patch('participants.services.requests.get')
    def test_ateliers_handles_empty_response(self, mock_get):
        mock_resp = Mock()
        mock_resp.status_code = 200
        mock_resp.content = b''
        mock_resp.headers = {'Content-Type': 'text/html'}
        mock_get.return_value = mock_resp

        resp = self.client.get('/api/participants/ateliers/')
        self.assertEqual(resp.status_code, 502)
        self.assertIn('error', resp.json())

    @patch('participants.services.requests.get')
    def test_ateliers_handles_non_json_response(self, mock_get):
        mock_resp = Mock()
        mock_resp.status_code = 200
        mock_resp.content = b'<html>oops</html>'
        mock_resp.headers = {'Content-Type': 'text/html'}
        mock_resp.json.side_effect = ValueError('No JSON')
        mock_get.return_value = mock_resp

        resp = self.client.get('/api/participants/ateliers/')
        self.assertEqual(resp.status_code, 502)
        self.assertIn('error', resp.json())
