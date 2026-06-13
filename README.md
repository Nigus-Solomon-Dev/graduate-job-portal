# Job Portal for Fresh Graduates

A simple and complete job portal website built for university project using PHP, MySQL, HTML, CSS, and JavaScript.

## 🎯 Project Overview

This is a **Computer Science 3rd Year University Project** that demonstrates a complete web application with user authentication, role-based access control, and CRUD operations.

### 👥 User Roles
- **Admin**: Manage users and job postings
- **Employer**: Post jobs and view applicants  
- **Graduate**: Browse jobs and submit applications

## 🛠️ Technology Stack

- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Server**: Apache (XAMPP)
- **File Upload**: PDF CV uploads

## 📋 Features

### Authentication System
- User registration and login
- Password hashing with PHP `password_hash()`
- Session-based authentication
- Role-based access control

### Graduate Features
- Profile management with skills
- Browse available jobs
- Apply for jobs with CV upload
- View application history

### Employer Features  
- Company profile management
- Post job vacancies
- View job applicants
- Download applicant CVs

### Admin Features
- View all users (graduates & employers)
- Manage job postings
- Delete inappropriate content

## 🗄️ Database Schema

```sql
-- Users table (handles all user types)
users: id, name, email, password, role, skills, company_name, created_at

-- Jobs table  
jobs: id, employer_id, title, location, description, created_at

-- Applications table
applications: id, job_id, graduate_id, cv_path, applied_at
```

## 🚀 Installation Guide (XAMPP)

### Prerequisites
- XAMPP installed on your system
- Web browser (Chrome, Firefox, etc.)

### Step-by-Step Setup

1. **Download and Install XAMPP**
   - Download from: https://www.apachefriends.org/
   - Install with Apache, MySQL, and PHP

2. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL** services

3. **Setup Project Files**
   ```bash
   # Copy project folder to XAMPP htdocs
   C:\xampp\htdocs\job-portal\
   ```

4. **Create Database**
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Create new database named `job_portal`
   - Import the `database.sql` file

5. **Configure Database Connection**
   - File: `config/database.php`
   - Default settings work with XAMPP:
     ```php
     DB_HOST = 'localhost'
     DB_USER = 'root' 
     DB_PASS = ''
     DB_NAME = 'job_portal'
     ```

6. **Set File Permissions**
   - Ensure `uploads/cvs/` folder is writable
   - Create folder if it doesn't exist

7. **Access the Application**
   - Open browser: http://localhost/job-portal/

## 👤 Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@jobportal.com | password |
| Employer | hr@techcorp.com | password |
| Graduate | john@example.com | password |

## 📁 Project Structure

```
job-portal/
├── config/
│   └── database.php          # Database configuration
├── includes/
│   ├── header.php           # Common header
│   ├── footer.php           # Common footer  
│   └── functions.php        # Utility functions
├── uploads/
│   └── cvs/                 # CV file uploads
├── css/
│   └── style.css            # Main stylesheet
├── js/
│   └── script.js            # JavaScript functions
├── auth/
│   ├── login.php            # User login
│   ├── register.php         # User registration
│   └── logout.php           # User logout
├── admin/
│   ├── dashboard.php        # Admin dashboard
│   ├── users.php            # Manage users
│   └── jobs.php             # Manage jobs
├── employer/
│   ├── dashboard.php        # Employer dashboard
│   ├── post-job.php         # Post new job
│   └── applicants.php       # View applicants
├── graduate/
│   ├── dashboard.php        # Graduate dashboard
│   ├── profile.php          # Profile management
│   ├── jobs.php             # Browse jobs
│   └── applications.php     # View applications
├── index.php                # Homepage
├── database.sql             # Database schema
└── README.md               # This file
```

## 🔒 Security Features

- **SQL Injection Prevention**: PDO prepared statements
- **Password Security**: PHP `password_hash()` and `password_verify()`
- **File Upload Security**: PDF-only validation, file size limits
- **Input Validation**: Server-side and client-side validation
- **Session Management**: Secure session handling
- **Role-based Access**: Function-level access control

## 🧪 Testing the Application

### Test User Registration
1. Go to registration page
2. Create accounts for different roles
3. Verify email validation works

### Test Job Posting (Employer)
1. Login as employer
2. Post a new job
3. Verify job appears in listings

### Test Job Application (Graduate)  
1. Login as graduate
2. Browse available jobs
3. Upload CV and apply
4. Check application status

### Test Admin Functions
1. Login as admin
2. View all users and jobs
3. Test delete functionality

## 📝 Viva Questions & Answers

### Technical Questions

**Q: Why did you choose PHP over other backend technologies?**
A: PHP is widely used for web development, has excellent MySQL integration, and is suitable for academic projects. It's easy to deploy on XAMPP and has built-in security functions.

**Q: Explain your database design.**
A: I used a normalized design with three main tables. The users.nd gradingerstanding andy u easndards forc stamicades alownts and foldes commee code incluThses. nal purpoatioor educproject funiversity  This is a *:**Note*

---

nstructionstup ior seE fhis READMefer to ts
- R accountemoovided d with pr- Teste.sql`
as `databhema ine sctabase daeview th Rions
-anatr explments focomode the c
- Check estions:poses and quademic purr ac

Fo📞 Support# esign

#esponsive d- Basic rts
tase da large fornation- No pagis
ioniltering optearch and f- Limited slity  
ionactt funreseNo password andling
- asic error hstem
- Bfication syemail veri
- No ions
nown Limitat🐛 Ksign

## ive dension, respovalidatorm ation**: Fegrnd Introntements
- **F state preparedns witheratioCRUD opns**: ioOperatL el)
- **SQlevns (basic on of concereparati*: SVC Concepts***Magement
- e man stat: Useranagement**ession M **S storage
-ndloads a upfileg**: Secure Handlin- **File alidation
ion, input vthorizat auntication,Authecurity**: 
- **Web Selationshipswith red schema lizerma*: Nosign*base De
- **Datastrates:ect demon

This projutcomesng OLearni Academic ## 🎓ting.

tesnsive reheompTTPS, and czation, Hitiut sang, inp handlinrrorgging, ed lo I would adroduction,cepts. For pg core condemonstratin project emicacads an 
A: This iy?**ion-read productode your c

**Q: Iserience.er user expAX for bett AJementso implAlfication. oyer verimpland eories, categb ters, joh filanced searcns, advotificatio nd emaild adA: I woul?**
this systemimprove d you How woul

**Q: conflicts.vent o pregeneration tename  filue and uniqs,e limite sizon, filatinly validented PDF-oplem I imging.hallenurity was cpload sec: File u*
Aace?* you f didhallengesQ: What cions

**uestt QProjec
### ss.
cceage aestricts ps control rcesd acbase Role-d_verify()`.`passworh itd verified wash()` anssword_h`pasing shed uds are haon. Passwortiicahents for aut PHP sessionA: I usem.**
ten sysnticatio autheplain your.

**Q: Exxecutione e SQL codiciousventing mal, prezedriparametere  aser inputs All ulication.ut the appughoments throtateared srepDO pA: I use P**
n?ioSQL injectvent u preHow do yoQ: ns.

**icatiopland aprs, , usebetween jobsgrity  inteeferentialaintain rs m keygnd. Foreiole fiel with a ruser typesdles all e han tabl