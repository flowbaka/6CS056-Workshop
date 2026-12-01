# 6CS056 – Advanced Full Stack Development
## Workshop 3 Report: Building a REST API in Laravel

| Field | Details |
| :--- | :--- |
| **Student Name** | Kshitiz Shrestha |
| **Module** | 6CS056 – Advanced Full Stack Development |
| **Workshop** | Week 3 – REST APIs in Laravel |
| **GitHub Repository** | https://github.com/flowbaka/6CS056-Workshop |
| **Workshop 3 Branch** | https://github.com/flowbaka/6CS056-Workshop/tree/Workshop3 |
| **Date** | 1 December 2026 |

---

## 1. Objective & Overview

Building on top of the Week 2 MVC web application for the Training Institute, Workshop 3 extends the Laravel backend with a stateless **JSON REST API** so external clients (such as mobile apps or SPAs) can perform full CRUD operations on **Students** and **Courses** alongside the existing Blade web interface.

### Key Deliverables Implemented
1. **API Component Installed:** Ran `php artisan install:api` to install Laravel Sanctum and generate `routes/api.php`.
2. **Form Request Validation (`app/Http/Requests/`):** Extracted validation rules out of controllers (Separation of Concerns):
   - `Student/StoreStudentRequest.php` & `Student/UpdateStudentRequest.php` (uses `Rule::unique('students', 'email')->ignore($student->id)` for updates)
   - `Course/StoreCourseRequest.php` & `Course/UpdateCourseRequest.php` (validates numeric fee, integer duration, boolean `is_active`, and enum difficulty `Easy`/`Medium`/`Hard`)
3. **Eloquent API Resources (`app/Http/Resources/`):**
   - `StudentResource.php` — formats student output (`id`, `name`, `email`, `phone`, `address`, `date_of_birth`, computed `age`)
   - `CourseResource.php` — formats course output (`id`, `name`, `description`, `duration`, `fee`, `formatted_fee`, `difficulty`, `is_active`)
4. **REST API Controllers (`app/Http/Controllers/Api/`):**
   - `Api/StudentController.php` & `Api/CourseController.php` created with `--api` (5 methods: `index`, `store`, `show`, `update`, `destroy`) returning standard HTTP status codes (`200`, `201`, `204`).
5. **API Routes (`routes/api.php`):**
   - Registered `students` and `courses` with `Route::apiResource(...)` inside `Route::name('api.')->group(...)` so API route names never collide with existing web routes.

---

## 2. Registered API Endpoints (`php artisan route:list --path=api`)

| Resource | HTTP Method | Endpoint | Controller Action | Expected Status |
| :--- | :--- | :--- | :--- | :--- |
| **Students** | `GET` | `/api/students` | `Api\StudentController@index` | `200 OK` |
| **Students** | `POST` | `/api/students` | `Api\StudentController@store` | `201 Created` / `422` |
| **Students** | `GET` | `/api/students/{student}` | `Api\StudentController@show` | `200 OK` / `404` |
| **Students** | `PUT/PATCH` | `/api/students/{student}` | `Api\StudentController@update` | `200 OK` / `422` |
| **Students** | `DELETE` | `/api/students/{student}` | `Api\StudentController@destroy` | `204 No Content` |
| **Courses** | `GET` | `/api/courses` | `Api\CourseController@index` | `200 OK` |
| **Courses** | `POST` | `/api/courses` | `Api\CourseController@store` | `201 Created` / `422` |
| **Courses** | `GET` | `/api/courses/{course}` | `Api\CourseController@show` | `200 OK` / `404` |
| **Courses** | `PUT/PATCH` | `/api/courses/{course}` | `Api\CourseController@update` | `200 OK` / `422` |
| **Courses** | `DELETE` | `/api/courses/{course}` | `Api\CourseController@destroy` | `204 No Content` |

---

## 3. API Testing Evidence (Postman)

All endpoints were tested locally against `http://127.0.0.1:8000` with the header `Accept: application/json` (and `Content-Type: application/json` for `POST`/`PUT` bodies).

### Test 1: Create Student — POST /api/students (201 Created)

Sent a JSON payload containing name, email, phone, address, and date_of_birth with Accept: application/json and Content-Type: application/json headers. The API validated the input via StoreStudentRequest, saved the student (ID 7), formatted the response using StudentResource (including computed age: 23), and returned HTTP 201 Created.

![Test 1: Create Student — POST /api/students (201 Created)](docs/screenshots/01-student-post-create-201.jpg)

### Test 2: List All Students — GET /api/students (200 OK)

Sent a GET request to /api/students. StudentController::index() returned StudentResource::collection(Student::all()) wrapped inside a standard JSON data array with HTTP 200 OK.

![Test 2: List All Students — GET /api/students (200 OK)](docs/screenshots/02-student-get-list-200.jpg)

### Test 3: Update Student — PUT /api/students/7 (200 OK)

Sent a PUT request to /api/students/7 keeping the student's existing email address. UpdateStudentRequest validated the payload using Rule::unique('students', 'email')->ignore($student->id), allowing the update without a false duplicate-email error, and returned the refreshed StudentResource with HTTP 200 OK.

![Test 3: Update Student — PUT /api/students/7 (200 OK)](docs/screenshots/03-student-put-update-200.jpg)

### Test 4: Delete Student — DELETE /api/students/7 (204 No Content)

Sent a DELETE request to /api/students/7. StudentController::destroy() removed the record from MySQL and returned an empty JSON response with HTTP 204 No Content.

![Test 4: Delete Student — DELETE /api/students/7 (204 No Content)](docs/screenshots/04-student-delete-204.jpg)

### Test 5: Validation Error Handling — POST /api/students (422 Unprocessable Entity)

Sent a POST request without required fields (name, email, phone). StoreStudentRequest automatically rejected the request and returned structured JSON field errors with HTTP 422 Unprocessable Entity.

![Test 5: Validation Error Handling — POST /api/students (422 Unprocessable Entity)](docs/screenshots/05-student-post-validation-422.jpg)

---

## 4. Courses API Verification Summary

All 5 Courses endpoints (`/api/courses`) were also verified end-to-end against MySQL (`WorkshopDB`):
- `GET /api/courses` → `200 OK` (JSON `data` collection via `CourseResource`)
- `POST /api/courses` (valid JSON) → `201 Created` (returns `id`, `name`, `description`, `duration`, `fee`, `formatted_fee`, `difficulty`, `is_active`)
- `POST /api/courses` (invalid difficulty) → `422 Unprocessable Entity`
- `GET /api/courses/{id}` → `200 OK`
- `PUT /api/courses/{id}` → `200 OK` (persists updated fields & returns `fresh()` resource)
- `DELETE /api/courses/{id}` → `204 No Content` (subsequent `GET` returns `404 Not Found`)

---

## 5. Conclusion

By separating API controllers (`--api`), Form Request validation classes, and Eloquent API Resources, the Training Institute backend now cleanly serves both HTML views for web browsers and standardized, stateless JSON responses for mobile and external clients.
