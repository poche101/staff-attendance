Staff Attendance app - setup
============================
This zip holds the app's own files. They go on top of a fresh Laravel project.

1. Create the project (once), in Git Bash:
     cd ~
     composer create-project laravel/laravel staff-attendance
     cd staff-attendance

2. Unzip this over it (say yes to overwrite):
     unzip -o ~/Downloads/staff-attendance-app.zip

3. Open .env and add these two lines (token = the SAME value you put in iPerform's .env as ATTENDANCE_API_TOKEN):
     IPERFORM_URL=https://iperform.christembassylz5.org
     IPERFORM_TOKEN=paste-the-long-random-token-here
   Make a token with:  php -r "echo bin2hex(random_bytes(32));"
   (For local testing set IPERFORM_URL to your local iPerform, e.g. http://127.0.0.1:8000)

4. Create the tables and the first admin:
     php artisan migrate --seed
   Log in with username  admin  and password  ChangeMe123!  - then add your own admin on the Users page
   and delete this one.

5. Run it:
     php artisan serve --port=8001

How it is used
- Admin: Members > "Sync staff from iPerform" (copies the staff list).
- Organiser or admin: Sessions > New session (chapel / prayer meeting / staff meeting) > mark the register > Save.
- Admin: Monthly report > check the numbers > "Send to iPerform". iPerform fills Section 7 for each staff member.

Scoring (done in iPerform): score = sessions attended / sessions counted x 10.
Late counts as present. Excused sessions are left out of that person's total.
A session only counts once its register has been saved.

Chapel, book club and meetings
- Every weekday (Mon-Fri) gets a "Daily chapel service" session automatically (about 22 a month).
  Tuesday's chapel is the 3-hour prayer. It feeds iPerform Section 7 row 2 (Chapel Attendance).
  Chapel score = attended / 22 x 100 (e.g. 3 of 22 = 13.6%), which is 1.4 out of 10 on the Section 7 row.
  22 is fixed (change it with CHAPEL_EXPECTED=... in .env). Excused chapels are taken off the 22. Send to iPerform at month end.
- Every Tuesday also gets a "Tuesday Blue Elite Book Club" session automatically. It feeds Section 7 row 5 (Participation).
  Book club is scored out of 4 a month (change with BOOK_CLUB_EXPECTED=... in .env), so 1 of 4 = 25%, not 100%.
- Department / group meetings (staff meeting, prayer meeting) are NOT weekly: an organiser adds each one under Sessions >
  New session, picks the department, and marks the register. They feed row 5 too.
- Row 5 = all of those pooled: (book clubs + department meetings attended) / (4 book clubs + department meetings held for that person) x 10.
- A day with no meeting (public holiday etc.): open it and click "Cancel session (no meeting)". It then counts for nobody.
  On a Tuesday, cancel both the chapel and the book club if neither was held.
- Run  php artisan migrate  after unzipping the update.

Departments come from iPerform: "Sync staff from iPerform" copies each person's department, and the department lists
(new session, new user) are built from those. There is nothing to type in by hand.
