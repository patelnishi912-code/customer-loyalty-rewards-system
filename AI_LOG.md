# AI Log

> Replace this template with YOUR real interactions (5–10). Include at least two real AI mistakes
> and how you found and fixed them. Only claim a fix you actually implemented and tested.

## Interaction 1
**Prompt:** (paste the prompt you gave the AI)
**Result:** (what it produced; what you kept or changed)

## Interaction N – AI mistake
**Prompt:**
**AI mistake:**
**How I identified it:** (the test you ran or error you saw)
**Correction:** (what you changed; commit message)

### Good things to test for AI mistakes in this project
- Is the "already used" check done in the UPDATE itself, or only in a separate SELECT (race condition)?
- Can a logged-in customer open `/admin/...` URLs directly?
- Do all POST forms and AJAX calls send the CSRF token? Is user input escaped when displayed?
- Can two simultaneous redeem requests push points below zero?
- Are failed and duplicate scans logged and rate-limited?
- Does the folder/URL path (`BASE_URL`) match where you put the project in XAMPP?
