# Workshop 3 Report - REST API in Laravel

Name: Kshitiz Shrestha  
Module: 6CS056 - Advanced Full Stack Development  
Date: 1 December 2026  
GitHub Link: https://github.com/flowbaka/6CS056-Workshop/tree/Workshop3  
PDF Report: [docs/Workshop3_Report.pdf](docs/Workshop3_Report.pdf)

In Workshop 3, I added a REST API to our Week 2 Training Institute Laravel project so external apps like a mobile app can use the same student and course data. I started from the Workshop2 branch and created a new Workshop3 branch in Git. Then I ran `php artisan install:api`, which installed Laravel Sanctum and added the `routes/api.php` file. Unlike `routes/web.php`, which returns Blade HTML pages for a web browser, `routes/api.php` returns JSON data and automatically puts `/api/` in front of every route URL.

To keep the code neat, I made separate API controllers inside `app/Http/Controllers/Api/` using the `--api` option for both `StudentController` and `CourseController`. Using `--api` creates only five methods (`index`, `store`, `show`, `update`, and `destroy`) because an API does not need `create` or `edit` HTML forms. After that, I moved the validation rules into Form Request classes (`StoreStudentRequest`, `UpdateStudentRequest`, `StoreCourseRequest`, and `UpdateCourseRequest`). For updating a student, I used `Rule::unique('students', 'email')->ignore($student->id)` so editing a student works even if their email stays the same. I also created `StudentResource` and `CourseResource` to control the exact JSON fields sent back, such as `age` for students and `formatted_fee` for courses. Finally, I registered both controllers in `routes/api.php` with `Route::apiResource()`.

After starting the local server with `php artisan serve`, I tested the endpoints in Postman using the `Accept: application/json` header and raw JSON bodies. Creating a new student or course with `POST` returned `201 Created`. Getting all records with `GET` and updating a record with `PUT` returned `200 OK`. Deleting a record with `DELETE` returned `204 No Content`. I also sent an empty `POST` request to `/api/students` to check validation, and Laravel returned `422 Unprocessable Entity` with the missing field errors. All the code and screenshots were pushed to the `Workshop3` branch on GitHub.

## Students API Screenshots

1. Create Student - POST /api/students (201 Created)
![POST /api/students](docs/screenshots/01-student-post-create-201.jpg)

2. Get All Students - GET /api/students (200 OK)
![GET /api/students](docs/screenshots/02-student-get-list-200.jpg)

3. Update Student - PUT /api/students/7 (200 OK)
![PUT /api/students/7](docs/screenshots/03-student-put-update-200.jpg)

4. Delete Student - DELETE /api/students/7 (204 No Content)
![DELETE /api/students/7](docs/screenshots/04-student-delete-204.jpg)

5. Validation Error - POST /api/students (422)
![Validation Error](docs/screenshots/05-student-post-validation-422.jpg)

## Courses API Screenshots

1. Create Course - POST /api/courses (201 Created)
![POST /api/courses](docs/screenshots/06-course-post-create-201.jpg)

2. Get All Courses - GET /api/courses (200 OK)
![GET /api/courses](docs/screenshots/07-course-get-list-200.jpg)

3. Update Course - PUT /api/courses/6 (200 OK)
![PUT /api/courses/6](docs/screenshots/08-course-put-update-200.jpg)

4. Delete Course - DELETE /api/courses/6 (204 No Content)
![DELETE /api/courses/6](docs/screenshots/09-course-delete-204.jpg)
