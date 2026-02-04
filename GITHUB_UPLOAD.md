# Upload Dental Clinic Project to GitHub

This guide walks you through putting your Dental Clinic project on GitHub so you can deploy it (e.g. to Railway) or share it.

---

## Prerequisites

- **Git** installed on your computer.  
  Check: open a terminal and run `git --version`. If it’s not installed, download from [git-scm.com](https://git-scm.com/).
- A **GitHub** account.  
  Create one at [github.com](https://github.com/) if you don’t have it.
- Your project folder: `c:\xampp\htdocs\dental-clinic` (or wherever it lives).

---

## Part 1: Create a new repository on GitHub

1. Log in to [github.com](https://github.com/).
2. Click the **+** (top right) → **New repository**.
3. Fill in:
   - **Repository name:** e.g. `dental-clinic` (no spaces).
   - **Description:** optional, e.g. `Dental Clinic Appointment Reservation System`.
   - **Public** (or Private if you prefer).
   - **Do not** check “Add a README file”, “Add .gitignore”, or “Choose a license” (your project already has these).
4. Click **Create repository**.
5. Leave the page open. You’ll need the repository URL (e.g. `https://github.com/YOUR_USERNAME/dental-clinic.git`).

---

## Part 2: Open a terminal in your project folder

- **In Cursor/VS Code:**  
  Terminal → New Terminal, then run:
  ```bash
  cd c:\xampp\htdocs\dental-clinic
  ```
- **Or in Windows:**  
  Open Command Prompt or PowerShell and run:
  ```bash
  cd c:\xampp\htdocs\dental-clinic
  ```

---

## Part 3: Initialize Git and make the first commit (if needed)

If this folder has **never** been a Git repo:

```bash
git init
```

Then stage and commit everything (`.gitignore` will exclude `.env`, `vendor/`, etc.):

```bash
git add .
git status
```

- Check that **`.env`** does **not** appear in the list. If it does, do not commit it; fix `.gitignore` first.
- When it looks correct:

```bash
git commit -m "Initial commit: Dental Clinic Laravel app"
```

If the folder **already** has a Git repo (there is a `.git` folder), just make sure everything is committed:

```bash
git add .
git status
git commit -m "Add Railway deploy config and docs"
```

(Use any commit message you like.)

---

## Part 4: Connect to GitHub and push

1. **Add the GitHub repo as `origin`**  
   Replace `YOUR_USERNAME` and `dental-clinic` with your GitHub username and repo name:

   ```bash
   git remote add origin https://github.com/YOUR_USERNAME/dental-clinic.git
   ```

   If you get “remote origin already exists”, use:

   ```bash
   git remote set-url origin https://github.com/YOUR_USERNAME/dental-clinic.git
   ```

2. **Rename branch to `main` (if needed)**  
   GitHub’s default branch is usually `main`:

   ```bash
   git branch -M main
   ```

3. **Push to GitHub**

   ```bash
   git push -u origin main
   ```

   - If GitHub asks to sign in, use your GitHub username and a **Personal Access Token** (not your normal password).  
     Create a token: GitHub → **Settings** → **Developer settings** → **Personal access tokens** → **Tokens (classic)** → **Generate new token**. Give it “repo” scope.
   - If you use **SSH** instead of HTTPS, the remote URL will look like:  
     `git@github.com:YOUR_USERNAME/dental-clinic.git`

---

## Part 5: Verify on GitHub

1. Open your repo in the browser: `https://github.com/YOUR_USERNAME/dental-clinic`.
2. You should see your project files (e.g. `app/`, `config/`, `DEPLOY_RAILWAY.md`, `railway/`, etc.).
3. Confirm that **`.env`** and **`vendor/`** are **not** in the file list (they are ignored by `.gitignore`).

---

## Summary checklist

- [ ] Git installed, GitHub account created
- [ ] New **empty** repo created on GitHub (no README/gitignore/license)
- [ ] Terminal opened in `c:\xampp\htdocs\dental-clinic`
- [ ] `git init` (if new repo), then `git add .` and `git commit`
- [ ] `git remote add origin https://github.com/YOUR_USERNAME/dental-clinic.git`
- [ ] `git branch -M main`
- [ ] `git push -u origin main`
- [ ] Check on GitHub that files are there and `.env` is not

---

## Later: making more changes and pushing

After you change code:

```bash
cd c:\xampp\htdocs\dental-clinic
git add .
git commit -m "Short description of what you changed"
git push
```

You can then use this repo with Railway (see **DEPLOY_RAILWAY.md**) or any other service that deploys from GitHub.
