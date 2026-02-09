$mysqlPath = "C:\xampp\mysql"
$dataPath = "$mysqlPath\data"
$backupPath = "$mysqlPath\backup"
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$oldDataPath = "$mysqlPath\data_old_$timestamp"

Write-Host "Starting MySQL Recovery..."

# 1. Stop MySQL (attempt)
Write-Host "Stopping MySQL..."
Get-Process mysqld -ErrorAction SilentlyContinue | Stop-Process -Force

# 2. Rename existing data folder
if (Test-Path $dataPath) {
    Write-Host "Renaming $dataPath to $oldDataPath"
    Rename-Item -Path $dataPath -NewName $oldDataPath
} else {
    Write-Error "Data folder not found!"
    exit 1
}

# 3. Create new data folder and copy backup
Write-Host "Creating new data folder from backup..."
Copy-Item -Path $backupPath -Destination $dataPath -Recurse

# 4. Copy ibdata1 (Crucial for InnoDB tables)
Write-Host "Restoring ibdata1..."
Copy-Item -Path "$oldDataPath\ibdata1" -Destination "$dataPath\ibdata1" -Force

# 5. Copy Database Folders (HMS, SmartLab, etc.)
# We exclude performance_schema, mysql, phpmyadmin initially to rely on the backup versions for system tables
# BUT sometimes user grants are in mysql db. Let's rely on backup for system tables first.
# If login fails later, we can restore mysql folder.

$databasesToRestore = @("hms", "smartlab_db", "test") 

foreach ($db in $databasesToRestore) {
    if (Test-Path "$oldDataPath\$db") {
        Write-Host "Restoring database: $db"
        Copy-Item -Path "$oldDataPath\$db" -Destination "$dataPath\$db" -Recurse -Force
    }
}

Write-Host "Recovery Complete. Please start MySQL from XAMPP Control Panel."
