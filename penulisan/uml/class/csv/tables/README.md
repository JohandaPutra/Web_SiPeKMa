# 📊 Flat CSV Format - Database Schema Tables

**Created:** May 19, 2026  
**Format:** Standard CSV (Flat, not nested)  
**Purpose:** Easy import to Excel, database tools, and visualization software

---

## 📂 Files in this Folder

### **Individual Table Files (8 files):**

| File | Rows | Description |
|------|------|-------------|
| **roles.csv** | 6 | Access control roles table |
| **prodis.csv** | 6 | Program Studi master data |
| **users.csv** | 10 | User accounts with RBAC |
| **jenis_kegiatans.csv** | 5 | Activity type master data |
| **jenis_pendanaans.csv** | 5 | Funding source master data |
| **kegiatans.csv** | 17 | Core kegiatan entity (MAIN) |
| **approval_histories.csv** | 11 | Audit trail for approvals |
| **kegiatan_files.csv** | 12 | File attachments storage |

### **Relationships File:**

| File | Rows | Description |
|------|------|-------------|
| **relationships.csv** | 11 | All 10 FK relationships |

**Total:** 9 files

---

## 📋 CSV Format Structure

### **Table Schema Format:**

```csv
column_name,data_type,constraint,key_type,indexed,notes
id,bigint,NOT NULL,PK,YES,Primary Key - Auto increment
name,varchar(255),NOT NULL,,,Full name
role_id,bigint,NOT NULL,FK,YES,FK to roles.id
created_at,datetime,NOT NULL,,,Timestamp created
```

**Columns:**
- `column_name` - Database column name
- `data_type` - MySQL data type (bigint, varchar, text, date, datetime, enum, decimal)
- `constraint` - Constraints (NOT NULL, UNIQUE, etc.)
- `key_type` - PK (Primary Key) or FK (Foreign Key)
- `indexed` - YES if column is indexed
- `notes` - Description and additional info

---

### **Relationships Format:**

```csv
source_table,source_column,relationship_type,target_table,target_column,cardinality,description
users,role_id,Foreign Key,roles,id,Many to 1,User belongs to one Role
kegiatans,user_id,Foreign Key,users,id,Many to 1,Kegiatan created by one User
```

**Columns:**
- `source_table` - Table containing the FK
- `source_column` - FK column name
- `relationship_type` - Always "Foreign Key"
- `target_table` - Referenced table
- `target_column` - Referenced column (usually `id`)
- `cardinality` - Relationship type (Many to 1, 1 to 1, etc.)
- `description` - Human-readable relationship description

---

## 🎯 How to Use

### **1. Open in Excel/Google Sheets:**

```
Open any .csv file
→ View column definitions
→ Sort/filter by key_type, indexed, etc.
→ Easy to read and share with team
```

### **2. Import to Database Tools:**

```
Use for:
- MySQL Workbench (import schema)
- DBeaver (table documentation)
- DataGrip (reference)
```

### **3. Create ER Diagram:**

```
Import to visualization tools:
- Draw.io (manual import)
- dbdiagram.io (convert to DBML)
- Lucidchart (import CSV)
```

### **4. Generate Documentation:**

```
Process with scripts:
- Convert to Markdown tables
- Generate SQL DDL
- Create API documentation
```

---

## 💡 Advantages of Flat Format

### **✅ vs Nested Format** (sipekma-database-schema-drawio.csv)

| Aspect | Flat CSV (this folder) | Nested CSV |
|--------|----------------------|------------|
| **Readability** | ⭐⭐⭐⭐⭐ High | ⭐⭐ Medium |
| **Excel Compatible** | ✅ Perfect | ⚠️ Shows separators |
| **Sortable** | ✅ By any column | ❌ Limited |
| **Filterable** | ✅ Easy | ❌ Difficult |
| **One Row = One Column** | ✅ Yes | ❌ No (multiple columns in one row) |
| **Import to DB** | ✅ Direct | ⚠️ Needs parsing |
| **File Size** | Larger (9 files) | Smaller (1 file) |
| **Use Case** | Documentation, analysis | Quick import to diagram tools |

---

## 📊 Example Use Cases

### **Use Case 1: Review Schema in Excel**

```
1. Open users.csv in Excel
2. See all 9 columns defined
3. Check which columns are:
   - PK: id
   - FK: role_id, prodi_id
   - Indexed: username, email, role_id, prodi_id
   - Required: All except notes
```

### **Use Case 2: Verify Relationships**

```
1. Open relationships.csv
2. See all 10 FK connections
3. Verify cardinality (all Many to 1)
4. Check FK column names match table definitions
```

### **Use Case 3: Generate SQL DDL**

```python
# Example script
import csv

with open('users.csv') as f:
    reader = csv.DictReader(f)
    for row in reader:
        print(f"{row['column_name']} {row['data_type']} {row['constraint']}")
```

---

## 🔄 Comparison with Other Formats

### **Format Options Available:**

| Format | Location | Best For |
|--------|----------|----------|
| **Flat CSV** | `csv/tables/*.csv` (this folder) | Excel, documentation, analysis |
| **Nested CSV** | `csv/sipekma-database-schema-drawio.csv` | Quick import to Draw.io |
| **DBML** | `reference/sipekma-dbdiagram.dbml` | dbdiagram.io import |
| **UML CSV** | `csv/sipekma-classes-drawio.csv` | UML Class with methods |

**Recommendation:** Use flat CSV for documentation, nested CSV for diagramming.

---

## 📝 Notes

- All timestamps (`created_at`, `updated_at`) are included
- Enum values are listed in notes column (comma-separated)
- Composite indexes are documented in notes
- All tables follow Laravel naming conventions
- PK is always `id` (bigint, auto-increment)
- FK naming: `{referenced_table}_id` (singular)

---

**Created for:** SIPEKMA Database Schema Documentation  
**Version:** 2.1.1  
**Compliant with:** MySQL, Laravel 11, Standard CSV RFC 4180
