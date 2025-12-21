# Git Conventions & Contribution Guide

This project follows **Conventional Commits**, **clean branching strategy**, and **pull request discipline**.  
Commit messages are validated using **commitlint** and **husky**.

> ⚠️ GitHub Copilot MUST follow these rules when generating commit messages, branches, and PR titles.

---

## 1️⃣ Branch Naming Convention

All branches MUST follow this format:



<type>/<short-description>


### Allowed branch types

| Type        | Usage |
|------------|------|
| feature     | New features |
| fix         | Bug fixes |
| hotfix      | Critical production fixes |
| refactor    | Code refactoring (no behavior change) |
| chore       | Maintenance tasks |
| docs        | Documentation changes |
| test        | Adding or updating tests |
| ci          | CI/CD related changes |

### Examples



feature/user-authentication
fix/payment-status-bug
refactor/coupon-rules-engine
chore/update-dependencies
docs/api-authentication
ci/github-actions-deploy


❌ **Invalid**


new-feature
bugfix123
feature_add_login


---

## 2️⃣ Commit Message Convention (Conventional Commits)

All commits MUST follow **Conventional Commits** format:



<type>(optional-scope): <short description>


### Allowed commit types

| Type     | Description |
|---------|------------|
| feat     | A new feature |
| fix      | A bug fix |
| refactor | Code refactor (no new feature, no bug fix) |
| chore    | Maintenance tasks |
| docs     | Documentation |
| test     | Tests |
| style    | Formatting, missing semicolons, etc |
| perf     | Performance improvements |
| ci       | CI/CD changes |
| build    | Build system or dependencies |
| revert   | Reverting a commit |

### Examples



feat(auth): add OTP login support
fix(payment): handle failed momo payment status
refactor(coupons): simplify rule validation logic
chore(env): clean up unused environment variables
docs(readme): update setup instructions
ci(github): add production deploy workflow


❌ **Invalid**


update login
fixed bug
changes
commit 123


---

## 3️⃣ Commit Scope (Recommended)

Scopes should match:
- module name
- feature name
- domain concept

### Good scopes



auth
payment
appointments
coupons
users
settings
api
ui


Example:


fix(coupons): prevent duplicate user assignment


---

## 4️⃣ Commit Rules (Enforced by Husky & Commitlint)

- ✅ Use **present tense** ("add", not "added")
- ✅ Use **lowercase**
- ❌ No trailing period
- ❌ No vague messages
- ❌ No multiple changes in one commit

---

## 5️⃣ Pull Request (PR) Rules

### PR Title

PR titles MUST follow the **same format as commit messages**:



<type>(scope): short description


Example:


feat(payment): integrate momo sandbox flow


---

### PR Description Template

All PRs SHOULD include:

```md
## What was done
- Short summary of changes

## Why
- Business or technical reason

## How to test
- Steps to test manually or automatically

## Checklist
- [ ] Code builds successfully
- [ ] Tests added/updated
- [ ] No breaking changes (or documented)
- [ ] Commit messages follow conventions

6️⃣ Merge Strategy

✅ Squash & merge (preferred)

❌ No direct commits to main

❌ No force push to shared branches

7️⃣ Main Branch Rules
Branch	Purpose
main	Production-ready code
dev	Active development (optional)

Rules:

main is protected

All changes MUST come via PR

CI must pass before merge

8️⃣ Commit Examples (Good vs Bad)
✅ Good
feat(appointments): generate QR code for check-in
fix(auth): prevent token expiration race condition
refactor(settings): extract coupon validation service

❌ Bad
updated stuff
fix
final version
wip

9️⃣ Reverts

Use git revert with proper message:

revert: feat(payment): momo payment integration

🔟 GitHub Copilot Instructions (IMPORTANT)

When GitHub Copilot generates:

Commit messages → MUST follow Conventional Commits

Branch names → MUST follow branch naming rules

PR titles → MUST follow commit message format

Copilot MUST NOT generate:

vague commit messages

non-standard branch names

mixed or unclear commits
