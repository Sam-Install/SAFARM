# SAFARM 🌱

SAFARM is a full-stack farm management website built with **Laravel (backend)** and **React (frontend)**.  
It allows users to view farm products, contact the farm, and provides an admin dashboard for managing content.  

---

## 📂 Project Structure

SAFARM/
├── backend/ # Laravel API (products, contact form, admin auth)
├── frontend/ # React client (UI, product display, contact form)


---

## ⚙️ Features
- ✅ Product listing & management  
- ✅ Contact form with email sending (Laravel Mail)  
- ✅ Admin login page & dashboard  
- ✅ Responsive design with React + Tailwind CSS  
- ✅ API powered by Laravel (RESTful routes)  

---

## 🛠️ Tech Stack
- **Frontend:** React, Tailwind CSS, React Router  
- **Backend:** Laravel 10, PHP 8  
- **Database:** MySQL  
- **Email:** Laravel Mail (SMTP via Gmail/Outlook)  
- **Version Control:** Git & GitHub  

---

## 🚀 Setup & Installation

### 1. Clone the repository
```bash
git clone https://github.com/<your-username>/SAFARM.git
cd SAFARM

2. Backend (Laravel)
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve

3. Frontend (React)
cd ../frontend
npm install
npm run dev

📬 Contact Form

The contact form sends emails using Laravel Mail.
Configure your SMTP credentials in backend/.env:

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="SAFARM"
