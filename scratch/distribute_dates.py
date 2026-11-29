import sqlite3
import datetime

db_path = '/Applications/XAMPP/xamppfiles/htdocs/konyatupbebek/db/konyatupbebek.db'
conn = sqlite3.connect(db_path)
cursor = conn.cursor()

# Get all blogs ordered by ID descending
cursor.execute("SELECT id FROM blogs ORDER BY id DESC")
rows = cursor.fetchall()

# Start from today, subtract 4 days for each older post
current_date = datetime.datetime.now()

for row in rows:
    blog_id = row[0]
    # format as YYYY-MM-DD HH:MM:SS
    date_str = current_date.strftime("%Y-%m-%d %H:%M:%S")
    cursor.execute("UPDATE blogs SET created_at = ? WHERE id = ?", (date_str, blog_id))
    
    current_date -= datetime.timedelta(days=4, hours=3, minutes=15)

conn.commit()
conn.close()
print(f"Distributed dates for {len(rows)} blogs.")
