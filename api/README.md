# 🔐 Portfolio Secret Keys API

A comprehensive REST API for managing secret keys in the Portfolio admin system.

## 📋 Base URL
```
http://localhost/portfolio/api
```

## 🚀 Quick Start

### 1. Check API Status
```bash
GET /api/status
```

### 2. Get All Secret Keys
```bash
GET /api/secret-keys
```

### 3. Create New Secret Key
```bash
POST /api/secret-keys
```

## 📚 API Endpoints

### 🔑 Secret Keys Management

#### Get All Active Secret Keys
```http
GET /api/secret-keys
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "key_value": "ADMIN-2",
      "is_active": true,
      "created_at": "2025-01-12 10:30:00",
      "expires_at": "2025-01-19 10:30:00",
      "days_remaining": 7
    }
  ],
  "count": 1,
  "message": "Secret keys retrieved successfully"
}
```

#### Create New Secret Key
```http
POST /api/secret-keys
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 2,
    "key_value": "ADMIN-2025-KEY-002",
    "is_active": true,
    "created_at": "2025-01-12 11:00:00",
    "expires_at": "2025-01-19 11:00:00",
    "days_remaining": 7
  },
  "message": "Secret key created successfully"
}
```

#### Reactivate Secret Key
```http
PUT /api/secret-keys?id=1
```

**Response:**
```json
{
  "success": true,
  "message": "Secret key reactivated successfully"
}
```

#### Deactivate Secret Key
```http
DELETE /api/secret-keys?id=1
```

**Response:**
```json
{
  "success": true,
  "message": "Secret key deactivated successfully"
}
```

### 🔐 Authentication

#### Verify Secret Key
```http
POST /api/auth/verify
Content-Type: application/json

{
  "key": "ADMIN-2025-KEY-001"
}
```

**Response:**
```json
{
  "success": true,
  "valid": true,
  "data": {
    "id": 1,
    "key_value": "ADMIN-2025-KEY-001",
    "expires_at": "2025-01-19 10:30:00",
    "days_remaining": 7
  },
  "message": "Secret key is valid"
}
```

#### Admin Login
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@portfolio.com",
  "password": "admin123"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "user_id": 1,
    "email": "admin@portfolio.com",
    "login_time": "2025-01-12 11:30:00"
  },
  "message": "Login successful"
}
```

#### Admin Logout
```http
POST /api/auth/logout
```

**Response:**
```json
{
  "success": true,
  "message": "Logout successful"
}
```

### 📊 System Status

#### Get API Status
```http
GET /api/status
```

**Response:**
```json
{
  "success": true,
  "api_name": "Portfolio Secret Keys API",
  "version": "1.0.0",
  "status": "operational",
  "stats": {
    "database": "connected",
    "timestamp": "2025-01-12 11:30:00",
    "timezone": "UTC",
    "php_version": "8.1.0",
    "server_time": 1705054200,
    "active_secret_keys": 2,
    "total_users": 1,
    "expired_keys": 0,
    "keys_created_this_week": 2
  },
  "endpoints": {
    "secret-keys": {
      "GET": "Retrieve all active secret keys",
      "POST": "Create new secret key",
      "PUT": "Reactivate secret key",
      "DELETE": "Deactivate secret key"
    },
    "auth": {
      "POST /verify": "Verify secret key validity",
      "POST /login": "Admin authentication",
      "POST /logout": "Admin logout"
    },
    "status": {
      "GET": "API health and system information"
    }
  }
}
```

## 🧪 Testing with cURL

### Get All Secret Keys
```bash
curl -X GET http://localhost/portfolio/api/secret-keys
```

### Create New Secret Key
```bash
curl -X POST http://localhost/portfolio/api/secret-keys
```

### Verify Secret Key
```bash
curl -X POST http://localhost/portfolio/api/auth/verify \
  -H "Content-Type: application/json" \
  -d '{"key": "ADMIN-2025-KEY-001"}'
```

### Admin Login
```bash
curl -X POST http://localhost/portfolio/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email": "admin@portfolio.com", "password": "admin123"}'
```

### Check API Status
```bash
curl -X GET http://localhost/portfolio/api/status
```

## 🛠️ JavaScript Examples

### Fetch All Secret Keys
```javascript
fetch('/portfolio/api/secret-keys')
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Secret Keys:', data.data);
    }
  });
```

### Create New Secret Key
```javascript
fetch('/portfolio/api/secret-keys', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  }
})
.then(response => response.json())
.then(data => {
  if (data.success) {
    console.log('New Key:', data.data.key_value);
  }
});
```

### Verify Secret Key
```javascript
fetch('/portfolio/api/auth/verify', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    key: 'ADMIN-2025-KEY-001'
  })
})
.then(response => response.json())
.then(data => {
  if (data.valid) {
    console.log('Key is valid!');
  } else {
    console.log('Key is invalid or expired');
  }
});
```

## 🔒 Security Features

- **CORS Enabled**: Cross-origin requests allowed
- **Input Validation**: All inputs are sanitized
- **Error Handling**: Comprehensive error responses
- **Session Management**: Secure admin authentication
- **Key Expiration**: Automatic key expiration after 7 days

## 📝 Error Responses

### 400 Bad Request
```json
{
  "success": false,
  "message": "Key ID is required"
}
```

### 401 Unauthorized
```json
{
  "success": false,
  "message": "Invalid credentials"
}
```

### 404 Not Found
```json
{
  "success": false,
  "message": "API endpoint not found"
}
```

### 405 Method Not Allowed
```json
{
  "success": false,
  "message": "Method not allowed"
}
```

### 500 Internal Server Error
```json
{
  "success": false,
  "message": "Server error: Database connection failed"
}
```

## 🚀 Production Deployment

1. **Enable HTTPS**: Use SSL certificates for secure communication
2. **Rate Limiting**: Implement rate limiting for API endpoints
3. **Authentication**: Add API key authentication for production
4. **Logging**: Enable comprehensive API logging
5. **Monitoring**: Set up API health monitoring

---

**Your Portfolio Secret Keys API is now ready for use!** 🎉
