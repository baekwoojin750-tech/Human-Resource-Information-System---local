# Collabora Online Setup Guide

## Overview
This document outlines the migration from OnlyOffice to Collabora Online for document editing in the PSA-Local application.

## Changes Made

### 1. Docker Configuration
- **Replaced**: OnlyOffice DocumentServer container with Collabora Online
- **Location**: `docker-compose.yml`
- **Key Updates**:
  - Collabora service runs on port `9980` (instead of 8086)
  - Removed PostgreSQL and RabbitMQ dependencies
  - Removed OnlyOffice-specific data volumes
  - Added Collabora-specific volumes at `/opt/lool`

### 2. Environment Configuration
- **File**: `.env`
- **Updates**:
  ```
  COLLABORA_SERVER_URL=http://localhost:9980
  COLLABORA_ENABLED=true
  ```

### 3. Nginx Proxy Configuration
- **File**: `docker/nginx/default.conf`
- **Changes**:
  - Removed OnlyOffice proxy directives
  - Added Collabora proxy configurations for:
    - `/lool/` - Main Collabora endpoint
    - `/hosting/` - Hosting discovery
    - `/cool/` - COOL-specific endpoints

### 4. PHP Controllers
- **New File**: `app/Http/Controllers/CollaboraController.php`
  - Handles document serving and editing sessions
  - Manages document open/save operations
  - Generates Collabora URLs for embedding

### 5. Routes
- **File**: `routes/web.php`
- **Added**: New route group for Collabora at prefix `/collabora`
  - Mirrors Syncfusion routes for compatibility
  - Supports user templates and file manager integration

5. **Frontend Views**
- **New Files**:
  - `resources/views/collabora/editor.blade.php` - Document editing interface
  - `resources/views/collabora/viewer.blade.php` - Read-only document viewer
- **Removed Files**:
  - `resources/views/syncfusion/` - All Syncfusion views removed
- **Features**:
  - Full-screen document editors
  - Iframe embedding of Collabora Online
  - Keyboard shortcut support (Ctrl+S)
  - Error handling and notifications

6. **Deprecated Files Removed**:
   - `app/Http/Controllers/SyncfusionController.php`
   - `config/syncfusion.php`
   - `resources/views/syncfusion/` directory

## Deployment Instructions

### Step 1: Stop Current Containers
```powershell
docker-compose down
```

### Step 2: Clean up Old Volumes (Optional)
```powershell
docker volume rm psa-local_collabora_data
```

### Step 3: Start New Collabora Environment
```powershell
docker-compose up -d
```

### Step 4: Wait for Collabora to Start
The container includes a health check. Wait for it to be healthy:
```powershell
docker ps
# Look for psa-local-collabora with status "Up" (healthy)
```

### Step 5: Access Collabora Admin Console (Optional)
- URL: `http://localhost:9980/lool/adminConsole`
- Username: `admin`
- Password: `admin123`

## Migration Summary

**Old Setup**: OnlyOffice DocumentServer + Syncfusion EJ2 Web Components
- Required: PostgreSQL database, RabbitMQ message broker, complex SFDT JSON conversion
- Multiple services and dependencies
- Server-side document import/export via Syncfusion API

**New Setup**: Collabora Online
- Single lightweight container
- Native document handling (no conversion layer needed)
- Direct iframe embedding
- Simpler deployment and maintenance
- Built-in admin console for management

## File Support
Collabora Online supports the following formats:

**Text Documents**:
- DOCX (Microsoft Word)
- DOC (legacy Word)
- ODT (OpenDocument Text)
- RTF
- TXT

**Spreadsheets**:
- XLSX (Microsoft Excel)
- XLS (legacy Excel)
- ODS (OpenDocument Spreadsheet)
- CSV

**Presentations**:
- PPTX (Microsoft PowerPoint)
- PPT (legacy PowerPoint)
- ODP (OpenDocument Presentation)

**Other**:
- PDF (view only)

## Troubleshooting

### Collabora Container Won't Start
```powershell
# Check logs
docker logs psa-local-collabora

# Restart the service
docker restart psa-local-collabora
```

### Documents Not Loading
1. Verify Collabora is running: `http://localhost:9980/hosting/discovery`
2. Check that document URL is accessible from the container
3. Ensure file permissions are correct on the Laravel side
4. Check nginx proxy configuration in `docker/nginx/default.conf`

### Security Issues
- Collabora is configured with `DONT_GEN_SSL_CERT=true` for development
- For production, enable proper SSL certificates
- Configure proper `aliasgroup` settings for your domain

### Performance Optimization
- Collabora runs with default settings suitable for development
- For production, consider:
  - Increasing container memory allocation
  - Setting up Redis for session caching
  - Configuring proper SSL/TLS
  - Setting up load balancing for multiple instances

## Monitoring

### Container Health
```powershell
docker stats psa-local-collabora
```

### Service Discovery
```powershell
curl http://localhost:9980/hosting/discovery
```

### Admin Console
- Access at: `http://localhost:9980/lool/adminConsole`
- Username: `admin`
- Password: `admin123`

## Next Steps

1. **Test Document Editing**:
   - Create a test document in the file manager
   - Try opening it in the Collabora editor
   - Make edits and verify save functionality

2. **Integration Testing**:
   - Test user template editing
   - Verify file manager integration
   - Test across different document types

3. **Production Deployment**:
   - Update to production image (if using specific version)
   - Configure SSL/TLS certificates
   - Set up proper admin credentials
   - Configure memory and CPU limits
   - Set up monitoring and logging

## Support & Documentation

- **Collabora Online Docs**: https://docs.collaboraonline.com/
- **Docker Hub**: https://hub.docker.com/r/collabora/code
- **GitHub**: https://github.com/CollaboraOnline/online

## Rollback Instructions

To revert to a previous version:

1. Stop containers: `docker-compose down`
2. Checkout previous git commits for:
   - `docker-compose.yml`
   - `docker/nginx/default.conf`
   - `.env`
   - Route files
   - Controllers
3. Restore database and file backups if needed
4. Restart: `docker-compose up -d`

**Note**: This migration completely replaces the OnlyOffice + Syncfusion stack with Collabora Online. There is no option to switch back without restoring from git history.
