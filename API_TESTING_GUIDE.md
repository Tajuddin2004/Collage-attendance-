# API Testing Guide

## 🔗 Server URL
```
http://127.0.0.1:8000
```

## 📋 Test Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@college.edu | admin123 |
| Faculty | faculty@college.edu | faculty123 |
| Student | student@college.edu | student123 |

---

## 🧪 API Endpoints

### 1. **Login**
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@college.edu",
  "password": "admin123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGci...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
      "id": 1,
      "email": "admin@college.edu",
      "role": "admin",
      "first_name": "System",
      "last_name": "Administrator",
      "full_name": "System Administrator"
    }
  }
}
```

---

### 2. **Get Current User**
```http
GET /api/auth/me
Authorization: Bearer YOUR_TOKEN_HERE
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "email": "admin@college.edu",
    "role": "admin",
    "first_name": "System",
    "last_name": "Administrator",
    "full_name": "System Administrator"
  }
}
```

---

### 3. **Refresh Token**
```http
POST /api/auth/refresh
Authorization: Bearer YOUR_TOKEN_HERE
```

---

### 4. **Logout**
```http
POST /api/auth/logout
Authorization: Bearer YOUR_TOKEN_HERE
```

**Response:**
```json
{
  "success": true,
  "message": "Successfully logged out"
}
```

---

## 🔧 Testing with cURL

### Login
```bash
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"admin@college.edu","password":"admin123"}'
```

### Get User Info (with token)
```bash
curl -X GET http://127.0.0.1:8000/api/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"
```

---

## 🔧 Testing with PowerShell

### Login
```powershell
$body = @{email='admin@college.edu'; password='admin123'} | ConvertTo-Json
$response = Invoke-RestMethod -Uri 'http://127.0.0.1:8000/api/auth/login' -Method Post -Body $body -ContentType 'application/json'
$token = $response.data.access_token
```

### Get User Info
```powershell
$headers = @{Authorization="Bearer $token"}
Invoke-RestMethod -Uri 'http://127.0.0.1:8000/api/auth/me' -Headers $headers
```

---

## 📦 Postman Collection

Import `postman_collection.json` into Postman:
1. Open Postman
2. Click **Import**
3. Select `postman_collection.json`
4. Set variables:
   - `base_url`: http://127.0.0.1:8000
   - `token`: (Auto-filled after login)

---

## 🌐 Web Login

Visit: **http://127.0.0.1:8000**

- Click on test account credentials to auto-fill
- Login redirects to role-based dashboard

---

## ✅ All Tests Passed!

✓ Admin login working  
✓ Faculty login working  
✓ Student login working  
✓ Protected endpoints working  
✓ Token authentication working  
✓ Invalid credentials rejected  
✓ Web login page functional
