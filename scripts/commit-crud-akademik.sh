#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

branch='feature/crud-akademik-navigation'
if [[ $(git branch --show-current) != 'feature/crud-study-programs' ]]; then
    echo 'Jalankan script ini dari branch feature/crud-study-programs.' >&2
    exit 1
fi
if ! git diff --cached --quiet; then
    echo 'Staging area sudah berisi perubahan lain; kosongkan dulu sebelum menjalankan script.' >&2
    exit 1
fi
if git show-ref --verify --quiet "refs/heads/$branch"; then
    echo "Branch $branch sudah ada." >&2
    exit 1
fi

git switch -c "$branch"

# Daftar eksplisit menjaga perubahan lokal .gitignore dan config/db.php di luar commit.
git add -- \
    controllers/SiteController.php \
    controllers/StudyProgramController.php \
    controllers/LecturerController.php \
    controllers/StudentController.php \
    controllers/CourseController.php \
    models/Lecturers.php \
    models/Students.php \
    models/Courses.php \
    views/layouts/_header.php \
    views/study-program \
    views/lecturer \
    views/student \
    views/course \
    scripts/commit-crud-akademik.sh

git diff --cached --check
git commit -m 'feat: add academic CRUD and navigation'
