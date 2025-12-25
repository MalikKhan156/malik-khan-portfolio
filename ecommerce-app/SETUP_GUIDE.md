# 🚀 Setup Guide - E-commerce App

## Prerequisites
1. **Java 17+** - Download from Oracle/OpenJDK
2. **Maven 3.6+** - For building Java project
3. **MySQL 8.0+** - Database
4. **Node.js 18+** - For React frontend

## Database Setup
```sql
-- MySQL me ye commands run karo
CREATE DATABASE ecommerce_db;
CREATE USER 'ecommerce_user'@'localhost' IDENTIFIED BY 'password123';
GRANT ALL PRIVILEGES ON ecommerce_db.* TO 'ecommerce_user'@'localhost';
FLUSH PRIVILEGES;
```

## Backend Setup (Spring Boot)

### 1. Navigate to backend folder
```bash
cd ecommerce-app/backend
```

### 2. Install dependencies
```bash
mvn clean install
```

### 3. Run the application
```bash
mvn spring-boot:run
```

**Backend will run on:** http://localhost:8080

### 4. Test API
```bash
# Test if backend is running
curl http://localhost:8080/api/test
```

## Frontend Setup (React) - Coming Soon

### 1. Navigate to frontend folder
```bash
cd ecommerce-app/frontend
```

### 2. Install dependencies
```bash
npm install
```

### 3. Start development server
```bash
npm start
```

**Frontend will run on:** http://localhost:3000

## Common Issues & Solutions

### Backend Issues:
- **Port 8080 busy:** Change port in application.properties
- **Database connection error:** Check MySQL credentials
- **Java version error:** Use Java 17+

### Frontend Issues:
- **npm not found:** Install Node.js
- **Port 3000 busy:** React will suggest another port

## Project Structure
```
ecommerce-app/
├── backend/           # Java Spring Boot API
│   ├── src/main/java/com/ecommerce/
│   │   ├── model/     # Database entities
│   │   ├── repository/# Data access layer
│   │   ├── service/   # Business logic
│   │   └── controller/# REST endpoints
│   └── pom.xml        # Maven dependencies
└── frontend/          # React application
    ├── src/
    │   ├── components/# React components
    │   ├── pages/     # Page components
    │   └── services/  # API calls
    └── package.json   # npm dependencies
```

## Development Workflow
1. Start MySQL database
2. Run backend: `mvn spring-boot:run`
3. Run frontend: `npm start`
4. Open browser: http://localhost:3000