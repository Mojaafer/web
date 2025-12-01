# Product Requirements Document (PRD)
## Bilingual Website - Arabic & English

### Document Information
- **Version:** 1.0
- **Date:** December 2025
- **Status:** Draft
- **Framework:** CodeIgniter 4

---

## 1. Executive Summary

### 1.1 Purpose
This document outlines the requirements for building a bilingual (Arabic/English) website using the CodeIgniter 4 PHP framework. The website will support full RTL (Right-to-Left) for Arabic and LTR (Left-to-Right) for English with seamless language switching.

### 1.2 Goals
- Create a fully functional bilingual website
- Implement proper RTL support for Arabic language
- Provide easy language switching mechanism
- Build a scalable and maintainable codebase
- Follow CodeIgniter 4 best practices

---

## 2. Technical Requirements

### 2.1 Technology Stack
| Component | Technology |
|-----------|------------|
| Backend Framework | CodeIgniter 4.x |
| PHP Version | 8.1+ |
| Database | MySQL 8.0+ / MariaDB 10.4+ |
| Frontend | HTML5, CSS3, JavaScript |
| CSS Framework | Bootstrap 5 (with RTL support) |
| Template Engine | CodeIgniter Views |

### 2.2 Server Requirements
- Apache 2.4+ or Nginx
- PHP 8.1+ with extensions: intl, mbstring, json, mysqlnd
- Composer for dependency management

---

## 3. Feature Requirements

### 3.1 Language System

#### 3.1.1 Language Detection & Switching
- URL-based language prefix (e.g., `/en/`, `/ar/`)
- Language switcher in header/navigation
- Session-based language persistence
- Default language fallback (English)
- Browser language detection on first visit

#### 3.1.2 Localization
- Separate language files for each locale
- Date/time format localization
- Number format localization
- Currency format localization

### 3.2 RTL/LTR Support
- Automatic direction switching based on language
- RTL-compatible CSS framework (Bootstrap RTL)
- Mirrored layouts for RTL languages
- RTL-aware form elements
- Bidirectional text support

### 3.3 Pages & Content

#### 3.3.1 Static Pages
| Page | Route (EN) | Route (AR) | Description |
|------|------------|------------|-------------|
| Home | `/en/` | `/ar/` | Landing page with hero section |
| About | `/en/about` | `/ar/about` | About us information |
| Services | `/en/services` | `/ar/services` | Services listing |
| Contact | `/en/contact` | `/ar/contact` | Contact form |

#### 3.3.2 Dynamic Content
- Blog/News section with bilingual posts
- Dynamic content management
- SEO-friendly URLs for both languages

### 3.4 Navigation
- Responsive navigation menu
- Mobile-friendly hamburger menu
- Language switcher integration
- Active page highlighting

### 3.5 Forms
- Contact form with validation
- Bilingual error messages
- CSRF protection
- Email notifications

---

## 4. Database Design

### 4.1 Tables

#### 4.1.1 Pages Table
```sql
CREATE TABLE pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(255) NOT NULL UNIQUE,
    title_en VARCHAR(255) NOT NULL,
    title_ar VARCHAR(255) NOT NULL,
    content_en TEXT,
    content_ar TEXT,
    meta_title_en VARCHAR(255),
    meta_title_ar VARCHAR(255),
    meta_description_en TEXT,
    meta_description_ar TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at DATETIME,
    updated_at DATETIME
);
```

#### 4.1.2 Settings Table
```sql
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(255) NOT NULL UNIQUE,
    value_en TEXT,
    value_ar TEXT,
    created_at DATETIME,
    updated_at DATETIME
);
```

#### 4.1.3 Contact Messages Table
```sql
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    language CHAR(2) DEFAULT 'en',
    ip_address VARCHAR(45),
    is_read BOOLEAN DEFAULT FALSE,
    created_at DATETIME
);
```

---

## 5. Architecture

### 5.1 Directory Structure
```
app/
├── Config/
│   ├── Routes.php          # Route definitions with language prefix
│   ├── App.php             # App configuration
│   └── Filters.php         # Filter configuration
├── Controllers/
│   ├── BaseController.php  # Base controller with language logic
│   ├── Home.php            # Home page controller
│   ├── Pages.php           # Static pages controller
│   └── Contact.php         # Contact form controller
├── Filters/
│   └── LanguageFilter.php  # Language detection filter
├── Helpers/
│   └── language_helper.php # Language helper functions
├── Language/
│   ├── en/
│   │   ├── App.php         # English translations
│   │   └── Validation.php  # Validation messages
│   └── ar/
│       ├── App.php         # Arabic translations
│       └── Validation.php  # Validation messages
├── Models/
│   ├── PageModel.php
│   ├── SettingModel.php
│   └── ContactModel.php
└── Views/
    ├── layouts/
    │   └── main.php        # Main layout template
    ├── partials/
    │   ├── header.php
    │   ├── footer.php
    │   └── nav.php
    ├── home/
    │   └── index.php
    ├── pages/
    │   ├── about.php
    │   └── services.php
    └── contact/
        └── index.php
```

### 5.2 URL Structure
- Language prefix in URL: `/{lang}/page`
- Examples:
  - English Home: `https://example.com/en/`
  - Arabic Home: `https://example.com/ar/`
  - English About: `https://example.com/en/about`
  - Arabic About: `https://example.com/ar/about`

---

## 6. User Interface

### 6.1 Layout Requirements
- Responsive design (mobile-first)
- Clean, modern aesthetic
- Consistent spacing and typography
- Accessible color contrast

### 6.2 Components
- Header with logo, navigation, language switcher
- Hero section on homepage
- Content sections with proper hierarchy
- Footer with links and contact info
- Call-to-action buttons

### 6.3 RTL Considerations
- Mirrored layout for Arabic
- Right-aligned text for Arabic
- Reversed flex directions
- Mirrored icons and images where appropriate
- Arabic-friendly typography (Noto Sans Arabic)

---

## 7. SEO Requirements

### 7.1 Meta Tags
- Unique title tags per language
- Meta descriptions in both languages
- Canonical URLs
- Hreflang tags for language alternates

### 7.2 URLs
- SEO-friendly slugs
- Consistent URL structure
- Proper redirects for language switching

---

## 8. Security Requirements

- CSRF protection on all forms
- Input validation and sanitization
- SQL injection prevention (using Query Builder)
- XSS prevention
- Secure session handling
- HTTPS enforcement

---

## 9. Performance Requirements

- Page load time < 3 seconds
- Optimized images
- Minified CSS/JS in production
- Browser caching
- Gzip compression

---

## 10. Testing Requirements

### 10.1 Functional Testing
- All pages render correctly in both languages
- Language switching works properly
- Forms submit and validate correctly
- Navigation works on all devices

### 10.2 RTL Testing
- Layout mirrors correctly
- Text alignment is correct
- Forms display properly
- Images/icons mirror appropriately

### 10.3 Browser Testing
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

---

## 11. Deliverables

1. Complete CodeIgniter 4 project
2. Database migration files
3. Language files (Arabic & English)
4. Responsive views with RTL support
5. Documentation (README)
6. Installation guide

---

## 12. Success Criteria

- [ ] Website loads in both English and Arabic
- [ ] Language switching works seamlessly
- [ ] RTL layout displays correctly for Arabic
- [ ] All forms function properly
- [ ] Responsive design works on all devices
- [ ] SEO meta tags are properly implemented
- [ ] Clean, maintainable code structure

---

## Appendix A: Arabic Translations Reference

| English | Arabic |
|---------|--------|
| Home | الرئيسية |
| About | من نحن |
| Services | الخدمات |
| Contact | اتصل بنا |
| Read More | اقرأ المزيد |
| Submit | إرسال |
| Name | الاسم |
| Email | البريد الإلكتروني |
| Message | الرسالة |
| Phone | الهاتف |
| Address | العنوان |

---

## Appendix B: Color Scheme

| Usage | Color Code |
|-------|------------|
| Primary | #2563eb |
| Secondary | #64748b |
| Success | #22c55e |
| Warning | #f59e0b |
| Danger | #ef4444 |
| Light | #f8fafc |
| Dark | #1e293b |
