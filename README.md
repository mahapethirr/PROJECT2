# PROJECT2 - Material Building E-Commerce

[![Build Status](https://github.com/mahapethirr/PROJECT2/actions/workflows/build.yml/badge.svg?branch=feature/dev1-update)](https://github.com/mahapethirr/PROJECT2/actions/workflows/build.yml)
[![Test Status](https://github.com/mahapethirr/PROJECT2/actions/workflows/test.yml/badge.svg?branch=feature/dev1-update)](https://github.com/mahapethirr/PROJECT2/actions/workflows/test.yml)
[![Deploy Status](https://github.com/mahapethirr/PROJECT2/actions/workflows/deploy.yml/badge.svg?branch=main)](https://github.com/mahapethirr/PROJECT2/actions/workflows/deploy.yml)

## Overview

PROJECT2 is a PHP-based e-commerce platform for building material sales with admin and customer portals.

**Live**: http://localhost:8080/

---

## 🚀 CI/CD Pipeline Status

| Workflow | Status | Trigger | Purpose |
|----------|--------|---------|---------|
| **Build** | [![Build](https://github.com/mahapethirr/PROJECT2/actions/workflows/build.yml/badge.svg)](https://github.com/mahapethirr/PROJECT2/actions/workflows/build.yml) | Push to `feature/dev1-update`, `main` | Build Docker image & test server |
| **Test** | [![Test](https://github.com/mahapethirr/PROJECT2/actions/workflows/test.yml/badge.svg)](https://github.com/mahapethirr/PROJECT2/actions/workflows/test.yml) | Push to `feature/dev1-update`, `main` | PHP lint & security checks |
| **Deploy** | [![Deploy](https://github.com/mahapethirr/PROJECT2/actions/workflows/deploy.yml/badge.svg)](https://github.com/mahapethirr/PROJECT2/actions/workflows/deploy.yml) | Push to `main` | Auto-deploy to production |

---

## 📋 Features

### Admin Portal
- ✅ Dashboard with sales overview
- ✅ Product management (CRUD)
- ✅ Category management
- ✅ User management
- ✅ Inventory tracking
- ✅ Sales reports

### Customer Portal (Pengguna)
- ✅ Home page with product showcase
- ✅ Product catalog
- ✅ Shopping cart
- ✅ Order management
- ✅ User profile

### Infrastructure
- 🐳 Docker containerization
- 📊 MySQL database
- 🔄 Automated CI/CD pipeline
- 🤖 Self-hosted GitHub Actions runner
- 🔐 Environment-based configuration

---

## 🛠️ Tech Stack

| Component | Technology |
|-----------|-----------|
| **Web Server** | Apache 2.4 + PHP 8.1 |
| **Database** | MySQL 8.0 |
| **Container** | Docker & Docker Compose |
| **CI/CD** | GitHub Actions + Self-Hosted Runner |
| **Frontend** | Bootstrap 5.3, HTML5, CSS3 |
| **Version Control** | Git |

---

## 🚀 Quick Start

### Prerequisites
- Docker & Docker Compose installed
- Git configured
- Windows PowerShell (or any terminal)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/mahapethirr/PROJECT2.git
   cd PROJECT2
   ```

2. **Start Docker containers**
   ```powershell
   cd PROJECT2
   docker-compose up -d
   ```

3. **Access the application**
   - **Home**: http://localhost:8080/
   - **Admin**: http://localhost:8080/admin/ (login as admin)
   - **Customer**: http://localhost:8080/pengguna/index.php (login as customer)

4. **Database**
   - MySQL accessible at `localhost:3306`
   - Username: `root`
   - Password: `rootpassword`
   - Database: `si_crud`

---

## 📁 Project Structure

```
PROJECT2/
├── PROJECT2/                 # Web application root
│   ├── index.php            # Login page
│   ├── connection.php       # Database configuration
│   ├── admin/               # Admin panel
│   │   ├── index.php        # Admin router
│   │   ├── pages/           # Admin pages (dashboard, products, users, etc.)
│   │   ├── header.php       # Admin header
│   │   ├── sidebar.php      # Admin sidebar
│   │   └── assets/          # CSS, JS, images
│   ├── pengguna/            # Customer portal
│   │   ├── index.php        # Customer home
│   │   └── debug.php        # Debug page
│   ├── assets/              # Global assets
│   ├── product.html         # Product page
│   ├── about.html           # About page
│   └── contact.html         # Contact page
├── Dockerfile               # Docker image config
├── docker-compose.yml       # Docker services config
├── .github/
│   └── workflows/           # CI/CD workflows
│       ├── build.yml        # Build workflow
│       ├── test.yml         # Test workflow
│       └── deploy.yml       # Deploy workflow
├── actions-runner/          # GitHub Actions runner
├── CI-CD-SETUP.md          # CI/CD documentation
└── README.md               # This file
```

---

## 🔄 CI/CD Workflow

### Build Pipeline
```
Push Code
  ↓
Build Workflow (build.yml)
  • Build Docker image
  • Start containers
  • Test HTTP 200 response
  ↓
Test Workflow (test.yml)
  • PHP syntax validation
  • Security checks
  • Config validation
  ↓
Results → GitHub Actions Dashboard
```

### Deployment Pipeline
```
Push to main
  ↓
All workflows pass
  ↓
Deploy Workflow (deploy.yml)
  • Stop old containers
  • Pull latest code
  • Build new image
  • Start containers
  • Verify deployment
  ↓
Production Updated ✓
```

---

## 👤 Users & Credentials

### Admin Account
- **Username**: admin
- **Password**: admin123 (or your configured password)
- **Role**: Admin
- **Access**: Dashboard, Product Management, User Management

### Customer Account (Pengguna)
- **Username**: testuser
- **Password**: testuser (or your configured password)
- **Role**: Pengguna (Customer)
- **Access**: Product Catalog, Orders

*Note: Create additional users through admin panel*

---

## 🗄️ Database Schema

### Main Tables
- `users` - User accounts (admin, pengguna roles)
- `tb_barang` - Products/Items
- `tb_kategori` - Product categories
- `tb_kondisi` - Item conditions
- `tb_pelanggan` - Customer information
- `tb_penjualan` - Sales/Orders

### Database Import
```powershell
# Database is auto-imported from si_crud (1).sql
docker-compose exec db bash -lc "mysql -u root -prootpassword si_crud < /path/to/sql/file"
```

---

## 🔧 Configuration

### Environment Variables
Configure in `docker-compose.yml`:
```yaml
environment:
  DB_HOST: db
  DB_USER: root
  DB_PASS: rootpassword
  DB_NAME: si_crud
  DB_PORT: 3306
```

### Database Connection
Edit `PROJECT2/connection.php`:
```php
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$db = getenv('DB_NAME') ?: 'si_crud';
```

---

## 🐛 Troubleshooting

### Port Already in Use
```powershell
# Check what's using port 8080
netstat -ano | findstr :8080

# If needed, change port in docker-compose.yml
```

### Container Won't Start
```powershell
# Check logs
docker-compose logs web
docker-compose logs db

# Rebuild image
docker-compose down
docker-compose up -d --build
```

### Database Connection Error
```powershell
# Verify MySQL is running
docker-compose ps db

# Check database exists
docker-compose exec db mysql -u root -prootpassword -e "SHOW DATABASES;"
```

### CI/CD Pipeline Issues
1. Check runner status: https://github.com/mahapethirr/PROJECT2/settings/actions/runners
2. View workflow logs: https://github.com/mahapethirr/PROJECT2/actions
3. Restart runner: `cd actions-runner && .\run.cmd`

---

## 📝 API Endpoints

### Admin APIs
- `GET /admin/index.php?page=dashboard` - Dashboard
- `GET /admin/index.php?page=data_barang` - Products list
- `GET /admin/index.php?page=kategori_barang` - Categories
- `GET /admin/index.php?page=kondisi_barang` - Item conditions
- `GET /admin/index.php?page=data_pelanggan` - Customers
- `GET /admin/index.php?page=management_user` - User management

### Customer Pages
- `GET /pengguna/index.php` - Home page
- `GET /product.html` - Products
- `GET /about.html` - About us
- `GET /contact.html` - Contact

---

## 🔐 Security

### Implemented
- ✅ Password hashing (PHP password_hash)
- ✅ Prepared statements (MySQLi)
- ✅ Session management
- ✅ Role-based access control
- ✅ Environment-based secrets

### Recommended Improvements
- [ ] HTTPS/SSL certificates
- [ ] Rate limiting
- [ ] Input validation middleware
- [ ] CSRF token protection
- [ ] SQL injection prevention layer

---

## 📊 Performance

- **Build Time**: ~2-3 minutes (first build)
- **Deploy Time**: ~30-60 seconds
- **Container Startup**: ~5 seconds
- **Database Query**: <100ms (average)

---

## 📄 License

MIT License - See LICENSE file for details

---

## 👨‍💻 Developer

**Project Owner**: mahapethirr

**Developers**:
- Dev1 (Feature branch: feature/dev1-update)

---

## 📞 Support

For issues or questions:
1. Check [CI-CD-SETUP.md](CI-CD-SETUP.md) for pipeline details
2. Review workflow logs: https://github.com/mahapethirr/PROJECT2/actions
3. Check runner status: https://github.com/mahapethirr/PROJECT2/settings/actions/runners

---

## 🎯 Next Steps

- [ ] Merge `feature/dev1-update` → `main` to trigger deployment
- [ ] Set up custom domain
- [ ] Add email notifications
- [ ] Implement payment gateway
- [ ] Add product reviews
- [ ] Mobile app development

---

**Last Updated**: December 1, 2025

**CI/CD Status**: ✅ Active and Running
