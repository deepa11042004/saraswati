# Hospital Management API - Swagger Documentation Guide

## 🎯 Quick Access

Your **complete Swagger/OpenAPI documentation** is now available at:

### **Primary URL:**

```
http://127.0.0.1:8000/api-docs.html
```

### **Alternative URLs:**

```
http://127.0.0.1:8000/
http://127.0.0.1:8000/api-docs
http://127.0.0.1:8000/api/documentation
```

All routes redirect to the Swagger UI interface where you can:

- ✅ View all 24 API endpoints
- ✅ See request/response schemas
- ✅ Test APIs directly (Try it out!)
- ✅ Download OpenAPI specification
- ✅ View data models and relationships

---

## 📖 What You Get

### Interactive Swagger UI Features:

1. **Browse by Category:**
    - Health Check (1 endpoint)
    - Departments (5 endpoints)
    - Doctors (5 endpoints)
    - Appointments (5 endpoints)
    - Contact Messages (5 endpoints)
    - Schedules (5 endpoints)

2. **Try It Out:**
    - Click "Try it out" on any endpoint
    - Fill in the parameters
    - Click "Execute"
    - See the actual API response

3. **View Schemas:**
    - Expand "Schemas" section at the bottom
    - See all data models
    - View field types and validations
    - Understand relationships

4. **Download Specification:**
    - Click on the link at the top
    - Download `swagger.json` file
    - Import into Postman, Insomnia, or other API tools

---

## 🚀 How to Use

### Step 1: Ensure Backend is Running

```bash
cd c:\xampp\htdocs\hospital-backend
php artisan serve --host=127.0.0.1 --port=8000
```

### Step 2: Open Swagger UI

Open your browser and go to:

```
http://127.0.0.1:8000/api-docs.html
```

### Step 3: Test an Endpoint

#### Example: Get All Departments

1. Scroll to **"Departments"** section
2. Click on **`GET /api/departments`**
3. Click **"Try it out"** button
4. Click **"Execute"** button
5. View the response below

#### Example: Create an Appointment

1. Scroll to **"Appointments"** section
2. Click on **`POST /api/appointments`**
3. Click **"Try it out"** button
4. Edit the request body JSON:
    ```json
    {
        "department_id": 1,
        "doctor_id": 1,
        "patient_name": "John Doe",
        "patient_email": "john@example.com",
        "patient_phone": "1234567890",
        "patient_type": "New Patient",
        "appointment_date": "2026-03-20 10:00:00",
        "message": "I need a checkup"
    }
    ```
5. Click **"Execute"**
6. See the created appointment in the response

---

## 📋 All Available Endpoints

### Health Check

- `GET /api/health` - Check API status

### Departments

- `GET /api/departments` - List all departments
- `POST /api/departments` - Create department
- `GET /api/departments/{id}` - Get department details
- `PUT /api/departments/{id}` - Update department
- `DELETE /api/departments/{id}` - Delete department

### Doctors

- `GET /api/doctors` - List doctors (filter by department)
- `POST /api/doctors` - Create doctor
- `GET /api/doctors/{id}` - Get doctor details
- `PUT /api/doctors/{id}` - Update doctor
- `DELETE /api/doctors/{id}` - Delete doctor

### Appointments

- `GET /api/appointments` - List appointments (with filters)
- `POST /api/appointments` - Book appointment
- `GET /api/appointments/{id}` - Get appointment details
- `PUT /api/appointments/{id}` - Update appointment
- `DELETE /api/appointments/{id}` - Cancel appointment

### Contact Messages

- `GET /api/contact-messages` - List messages
- `POST /api/contact-messages` - Submit message
- `GET /api/contact-messages/{id}` - Get message
- `PUT /api/contact-messages/{id}` - Update status
- `DELETE /api/contact-messages/{id}` - Delete message

### Lab Requests

- `GET /api/lab-requests` - List lab requests
- `POST /api/lab-requests` - Create lab request
- `GET /api/lab-requests/{id}` - Get lab request details

### Pharmacy Requests

- `GET /api/pharmacy-requests` - List pharmacy requests
- `POST /api/pharmacy-requests` - Create pharmacy request
- `GET /api/pharmacy-requests/{id}` - Get pharmacy request details

### Schedules

- `GET /api/schedules` - List schedules (with filters)
- `POST /api/schedules` - Create schedule
- `GET /api/schedules/{id}` - Get schedule
- `PUT /api/schedules/{id}` - Update schedule
- `DELETE /api/schedules/{id}` - Delete schedule

---

## 🔄 Import to Other Tools

### Postman

1. Open Postman
2. Click **"Import"**
3. Paste URL: `http://127.0.0.1:8000/swagger.json`
4. Click **"Import"**
5. All endpoints will be imported

### Insomnia

1. Open Insomnia
2. Go to **Dashboard** → **Create** → **Import from URL**
3. Enter: `http://127.0.0.1:8000/swagger.json`
4. Click **"Fetch and Import"**

### VS Code REST Client

1. Install REST Client extension
2. Use `swagger.json` to understand endpoints
3. Create `.http` files with requests

---

## 📦 OpenAPI File Location

The OpenAPI 3.0 specification file is located at:

```
c:\xampp\htdocs\hospital-backend\public\swagger.json
```

You can:

- Edit it to add more details
- Share it with your team
- Use it for code generation
- Import it into API management tools

---

## 🎨 Customization

To customize the Swagger UI appearance, edit:

```
c:\xampp\htdocs\hospital-backend\public\api-docs.html
```

You can:

- Change colors in the `<style>` section
- Modify UI configuration in the `SwaggerUIBundle` options
- Add authentication (if needed in future)

---

## 🔍 Swagger UI Features

### Filter Endpoints

Use the filter box at the top to search for specific endpoints:

- Type "appointment" to see only appointment endpoints
- Type "doctor" to see only doctor endpoints
- Type "GET" to see only GET requests

### Expand/Collapse

- Click **"Expand Operations"** to expand all endpoints
- Click **"Collapse Operations"** to collapse all
- Click individual endpoints to expand/collapse

### Models & Examples

Each endpoint shows:

- **Request body schema** (for POST/PUT)
- **Response schema** (200, 201, 404, 422)
- **Example values**
- **Required fields** (marked with \*)
- **Data types** (string, integer, boolean, etc.)

---

## 🧪 Testing in Swagger UI

### Test POST Request (Create Appointment)

1. Navigate to `POST /api/appointments`
2. Click "Try it out"
3. Use this sample JSON:
    ```json
    {
        "department_id": 1,
        "doctor_id": 1,
        "patient_name": "Jane Smith",
        "patient_email": "jane@example.com",
        "patient_phone": "9876543210",
        "patient_type": "New Patient",
        "appointment_date": "2026-03-25 14:00:00",
        "message": "Regular checkup"
    }
    ```
4. Click "Execute"
5. Check response status (should be 201)
6. Copy the `id` from response

### Test GET Request (View Appointment)

1. Navigate to `GET /api/appointments/{id}`
2. Click "Try it out"
3. Paste the `id` you copied above
4. Click "Execute"
5. See the appointment details

### Test PUT Request (Update Status)

1. Navigate to `PUT /api/appointments/{id}`
2. Click "Try it out"
3. Enter the appointment `id`
4. Update the request body:
    ```json
    {
        "status": "confirmed"
    }
    ```
5. Click "Execute"
6. Verify the status changed to "confirmed"

---

## 📊 Response Codes

All endpoints return standard HTTP status codes:

| Code | Meaning          | When                        |
| ---- | ---------------- | --------------------------- |
| 200  | OK               | Successful GET, PUT, DELETE |
| 201  | Created          | Successful POST             |
| 404  | Not Found        | Resource doesn't exist      |
| 422  | Validation Error | Invalid input data          |
| 500  | Server Error     | Something went wrong        |

---

## 💡 Tips & Tricks

1. **Use the search filter** - Quickly find endpoints
2. **Check the Models** - Scroll to bottom to see all data structures
3. **Try filtering** - Use query parameters in GET requests
4. **Copy curl commands** - Each request shows a curl command you can copy
5. **Download the spec** - Click the URL at top to download JSON

---

## 🌐 Access Points Summary

| URL                                   | Description                |
| ------------------------------------- | -------------------------- |
| `http://127.0.0.1:8000/api-docs.html` | Swagger UI Interface       |
| `http://127.0.0.1:8000/swagger.json`  | OpenAPI JSON Specification |
| `http://127.0.0.1:8000/api/health`    | API Health Check           |
| `http://127.0.0.1:8000/api/*`         | All API Endpoints          |

---

## 🎓 Next Steps

1. **Explore the API** using Swagger UI
2. **Test each endpoint** with real data
3. **Import to Postman** for your development workflow
4. **Share the URL** with your team
5. **Use for frontend development** - all schemas are documented

---

## 📞 Support

If you need more details about any endpoint:

1. Check the Swagger UI documentation
2. Look at the response examples
3. Check the Models section for data structures
4. Review the [README.md](README.md) for setup instructions

---

**Your complete API documentation is ready! 🎉**

Access it now at: **http://127.0.0.1:8000/api-docs.html**
