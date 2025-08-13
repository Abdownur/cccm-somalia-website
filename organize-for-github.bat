@echo off
echo.
echo ========================================
echo   CCCM Somalia Website - GitHub Prep
echo ========================================
echo.

echo Creating deployment folder...
if exist "github-upload" rmdir /s /q "github-upload"
mkdir "github-upload"

echo.
echo Copying essential files for GitHub...

:: Copy WordPress theme
echo Copying WordPress theme...
xcopy "wp-content\themes\cccm-somalia" "github-upload\wp-content\themes\cccm-somalia" /e /i /h /y

:: Copy documentation
echo Copying documentation...
if exist "docs" xcopy "docs" "github-upload\docs" /e /i /h /y

:: Copy configuration files
echo Copying configuration files...
if exist ".htaccess" copy ".htaccess" "github-upload\"
if exist "wp-config.php" copy "wp-config.php" "github-upload\"

:: Copy README and guides
echo Copying documentation files...
if exist "README.md" copy "README.md" "github-upload\"
if exist "README-COMPLETE.md" copy "README-COMPLETE.md" "github-upload\"
if exist "DEPLOYMENT-GUIDE.md" copy "DEPLOYMENT-GUIDE.md" "github-upload\"
if exist "PROJECT-SUMMARY.md" copy "PROJECT-SUMMARY.md" "github-upload\"
if exist "DEPLOYMENT-STATUS.md" copy "DEPLOYMENT-STATUS.md" "github-upload\"
if exist "GITHUB-DEPLOYMENT-STEPS.md" copy "GITHUB-DEPLOYMENT-STEPS.md" "github-upload\"
if exist "FINAL-DEPLOYMENT-CHECKLIST.md" copy "FINAL-DEPLOYMENT-CHECKLIST.md" "github-upload\"

:: Copy setup guides
if exist "LOCAL-SETUP-GUIDE.md" copy "LOCAL-SETUP-GUIDE.md" "github-upload\"
if exist "LOCAL-DEVELOPMENT-CHECKLIST.md" copy "LOCAL-DEVELOPMENT-CHECKLIST.md" "github-upload\"
if exist "installation-guide.md" copy "installation-guide.md" "github-upload\"

:: Copy .gitignore
if exist ".gitignore" copy ".gitignore" "github-upload\"

echo.
echo ========================================
echo   Files organized for GitHub upload!
echo ========================================
echo.
echo Next steps:
echo 1. Go to github.com and create new repository
echo 2. Name it: cccm-somalia-website
echo 3. Upload all files from 'github-upload' folder
echo 4. Follow GITHUB-DEPLOYMENT-STEPS.md
echo.
echo GitHub upload folder: github-upload\
echo.
pause