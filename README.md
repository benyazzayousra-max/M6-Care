# 🏥 M6 Care

### Hospital Management & Appointment Booking System

M6 Care is a web application developed to simplify hospital appointment management and help patients access medical services more easily.

The project is built with Laravel and provides a foundation for managing doctors, medical specialties, and online appointment requests.

---

## ✨ Features

- **Doctor Management:** Display doctors and their availability.
- **Medical Specialties:** Organize doctors by medical specialty.
- **Online Appointments:** Submit appointment requests through an online form.
- **Form Validation:** Validate patient information and appointment details.
- **Appointment Availability:** Prevent booking an already reserved time slot for the same doctor.
- **Appointment Status:** New appointment requests are saved with a pending status.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.2+ | Backend programming |
| Laravel 12 | Web application framework |
| MySQL / SQLite | Database options |
| HTML & CSS | Frontend structure and styling |
| JavaScript | Frontend interactions |
| Tailwind CSS | Styling |
| Vite | Frontend assets management |
| Composer | PHP dependencies |
| NPM | JavaScript dependencies |

## 📁 Project Structure

```text
M6-Care/
├── app/
│   ├── Http/Controllers/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── artisan
├── composer.json
└── package.json
```

## ⚙️ Installation

### 1. Clone the repository

```bash
git clone https://github.com/benyazzayousra-max/M6-Care.git
```

### 2. Enter the project directory

```bash
cd M6-Care
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Configure the environment

```bash
copy .env.example .env
```

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Configure the database

The example environment uses SQLite by default.

Create the SQLite database file if it does not exist:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Then run the migrations:

```bash
php artisan migrate
```

### 7. Install frontend dependencies

```bash
npm install
npm run build
```

### 8. Start the development server

```bash
php artisan serve
```

Open your browser at:

http://127.0.0.1:8000

## 🔐 Security

- Never upload your `.env` file.
- Do not publish real patient information or private medical data.
- Keep database credentials and secret keys private.

## 🚧 Project Status

M6 Care is a project under development. Additional features and improvements may be added in future versions.

## 👩‍💻 Developer

**Yousra Ben Yazza**

GitHub: [@benyazzayousra-max](https://github.com/benyazzayousra-max)

---

⭐ If you find this project interesting, feel free to explore the repository!