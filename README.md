# ShipX - Logistics Platform

A modern logistics platform built with Laravel featuring a responsive landing page and lead management system.

## Features

### Landing Page
- **Modern Design**: Dark theme with Tailwind CSS
- **Responsive Layout**: Mobile-first design with responsive navigation
- **Interactive Sections**: Hero, testimonials, features, and contact sections
- **Contact Form**: Multi-field form with file upload capability
- **Google Maps Integration**: Embedded map in contact section

### Lead Management System
- **CRUD Operations**: Create, Read, Update, Delete leads
- **File Uploads**: Attachment support for lead submissions
- **Dashboard**: Clean interface to manage all leads
- **Form Validation**: Server-side validation for all inputs

## Tech Stack

- **Backend**: Laravel 11
- **Frontend**: Tailwind CSS, Blade Templates
- **Database**: mysql
- **File Storage**: Laravel Storage (Public Disk)

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd logistics-assignment
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   php artisan migrate
   ```

5. **Storage link**
   ```bash
   php artisan storage:link
   ```

6. **Start the server**
   ```bash
   php artisan serve
   ```

## Database Schema

### Leads Table
- `id` - Primary key
- `name` - Lead name (required)
- `email` - Email address (required)
- `business_name` - Business name (optional)
- `phone` - Phone number (optional)
- `message` - Message content (required)
- `file` - Uploaded file path (optional)
- `timestamps` - Created/Updated timestamps

## Routes

### Web Routes
- `GET /` - Landing page
- `GET /leads` - Dashboard (list all leads)
- `POST /leads` - Store new lead
- `GET /leads/{id}` - View lead details
- `GET /leads/{id}/edit` - Edit lead form
- `PUT /leads/{id}` - Update lead
- `DELETE /leads/{id}` - Delete lead

### API Routes
- `GET /api/leads` - List all leads (JSON)
- `POST /api/leads` - Create new lead (JSON)
- `GET /api/leads/{id}` - Show single lead (JSON)
- `PUT /api/leads/{id}` - Update lead (JSON)
- `DELETE /api/leads/{id}` - Delete lead (JSON)

### API Response Format
```json
{
    "success": true,
    "data": {...},
    "message": "Operation successful"
}
```

## File Structure

```
├── app/
│   ├── Http/Controllers/
│   │   └── LeadController.php
│   └── Models/
│       └── Leads.php
├── database/
│   └── migrations/
│       └── create_leads_table.php
├── resources/views/
│   ├── landing.blade.php
│   ├── dashboard.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
└── routes/
    └── web.php
```

## Usage

1. **Landing Page**: Visit `/` to see the logistics platform homepage
2. **Submit Lead**: Fill out the contact form to create a new lead
3. **Manage Leads**: Visit `/leads` to view and manage all submissions or dashboard
4. **File Uploads**: Attachments are stored in `storage/app/public/attachments/`

## Configuration

- **File Upload**: Max 2MB files allowed
- **Storage**: Files stored in `public` disk
- **Validation**: All form fields validated server-side
- **Database**: mysql for development (configurable in `.env`)


