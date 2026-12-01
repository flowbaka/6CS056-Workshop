# Workshop 3 Report

- **Name:** Kshitiz Shrestha
- **Module:** 6CS056 - Advanced Full Stack Development
- **Date:** 1 December 2026
- **GitHub Repo:** https://github.com/flowbaka/6CS056-Workshop
- **Workshop 3 Branch:** https://github.com/flowbaka/6CS056-Workshop/tree/Workshop3
- **PDF Report:** [docs/Workshop3_Report.pdf](docs/Workshop3_Report.pdf)

## 1. Overview
In Workshop 3, I added a REST API to the Week 2 Laravel application for Students and Courses using `php artisan install:api`, Form Request classes for validation, API Resources for JSON output, and separate API controllers (`Api/StudentController` and `Api/CourseController`).

## 2. API Endpoints
| Method | Endpoint | Action | Status |
| :--- | :--- | :--- | :--- |
| GET | `/api/students` | Get all students | 200 OK |
| POST | `/api/students` | Create student | 201 Created |
| GET | `/api/students/{student}` | Get one student | 200 OK |
| PUT | `/api/students/{student}` | Update student | 200 OK |
| DELETE | `/api/students/{student}` | Delete student | 204 No Content |
| GET | `/api/courses` | Get all courses | 200 OK |
| POST | `/api/courses` | Create course | 201 Created |
| GET | `/api/courses/{course}` | Get one course | 200 OK |
| PUT | `/api/courses/{course}` | Update course | 200 OK |
| DELETE | `/api/courses/{course}` | Delete course | 204 No Content |

## 3. Postman Testing Screenshots

### 1. POST `/api/students` (Create Student - 201 Created)
Sent student JSON data in Postman. The API saved student ID 7 and returned `201 Created`.
![POST /api/students](docs/screenshots/01-student-post-create-201.jpg)

### 2. GET `/api/students` (Get All Students - 200 OK)
Requested all students and received the student list in JSON with status `200 OK`.
![GET /api/students](docs/screenshots/02-student-get-list-200.jpg)

### 3. PUT `/api/students/7` (Update Student - 200 OK)
Updated student ID 7 while keeping the same email address and received `200 OK`.
![PUT /api/students/7](docs/screenshots/03-student-put-update-200.jpg)

### 4. DELETE `/api/students/7` (Delete Student - 204 No Content)
Deleted student ID 7 and received an empty response with status `204 No Content`.
![DELETE /api/students/7](docs/screenshots/04-student-delete-204.jpg)

### 5. POST `/api/students` (Validation Error - 422 Unprocessable Entity)
Sent an empty request body to test validation. The API returned field errors with status `422`.
![Validation Error 422](docs/screenshots/05-student-post-validation-422.jpg)

## 4. Courses API
The same REST API setup was added for Courses (`StoreCourseRequest`, `UpdateCourseRequest`, `CourseResource`, and `Api/CourseController`) and verified across all 5 `/api/courses` endpoints.
