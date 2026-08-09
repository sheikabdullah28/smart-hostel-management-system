# Install PHP on Windows

## Option 1: Use winget (recommended)
1. Open PowerShell as Administrator.
2. Run:

```powershell
winget install --id PHP.PHP -e --accept-package-agreements --accept-source-agreements
```

3. Close and reopen PowerShell or restart the terminal.
4. Verify with:

```powershell
php -v
```

## Option 2: Download from php.net
1. Go to https://windows.php.net/download/
2. Download the latest PHP 8.x `VC15 x64 Thread Safe` zip.
3. Extract to a folder, for example `C:\php`.
4. Add `C:\php` to your system `PATH`.
5. Verify with:

```powershell
php -v
```

## Launch the PHP backend
From the repository root run:

```powershell
cd e:\smart_hotel_management
php -S localhost:8000 -t php-backend
```

Then open `http://localhost:8000` in your browser.
