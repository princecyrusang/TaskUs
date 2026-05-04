# 🚀 TaskUs - Minimalist Task Management Board

**TaskUs** is a clean, intuitive task management application built with Laravel. It helps users organize their workflow through a visual board, tracking tasks from creation to completion.

## ✨ Features
- **Visual Kanban Board**: Categorize tasks into "New", "In Progress", and "Completed".
- **Task Analytics**: A dedicated dashboard showing task distribution through interactive progress charts.
- **Priority Labeling**: Assign priorities like ASAP, High, and Low with color-coded indicators.
- **Responsive UI**: Built with Tailwind CSS for a smooth experience across different screen sizes.
- **CRUD Operations**: Seamlessly create, update, and delete tasks.

## 🛠️ Tech Stack
- **Framework:** [Laravel 11](https://laravel.com)
- **Frontend:** [Tailwind CSS](https://tailwindcss.com) & [Alpine.js](https://alpinejs.dev)
- **Database:** MySQL
- **Icons:** Heroicons / Inline SVGs

## 🚀 Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/princecyrusang/TaskUs
   cd TaskUs

2. **Install dependencies:**
**Bash:**
composer install
npm install && npm run dev

3. **Environment Setup:**
**Bash:**
cp .env.example .env
php artisan key:generate
4. **Database Migration:**
**Bash:**
php artisan migrate
5. **Run the application:**
**Bash:**
php artisan serve