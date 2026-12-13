# 08 — Demo and Submission Checklist

## Before the presentation

- [ ] Confirm the project runs in the instructor's expected environment.
- [ ] Prepare fictional room and reservation records.
- [ ] Confirm the database can be initialized from the project setup instructions (to be written during implementation).
- [ ] Test one successful request, one invalid date, one over-capacity request, and one overlapping date request.
- [ ] Test admin sign-in, room update, reservation status change, and sign-out.
- [ ] Remove real credentials and personal guest data from the demo.

## Suggested 5–7 minute presentation

1. **Problem and idea (30–45 sec):** what the hostel site helps guests and staff do.
2. **Guest flow (1–2 min):** browse a room, submit dates, see confirmation.
3. **Admin flow (1–2 min):** sign in, review a request, update status, manage a room.
4. **Technical explanation (1–2 min):** PHP form handling, PDO/MySQL tables, session login, validation and overlap rule.
5. **Conclusion (20–30 sec):** what works and one possible future improvement.

## Questions to be ready for

- What does PHP do in your project, and what does MySQL store?
- Why did you use PDO prepared statements?
- How do you prevent an invalid date range or over-capacity request?
- How does the site detect overlapping stays?
- How do admin-only pages know whether the user is signed in?
- What information is stored in each main table?

## Submission package to prepare during implementation

- Application source files.
- Database setup file or clear database setup instructions.
- A short README with local run steps and fictional demo login details (if the instructor asks for them; never use a real password).
- Screenshots or a short demo recording if requested.
- This foundation folder, updated if the implemented scope changes.

## Grading context from the supplied course outline

The individual dynamic website project is listed as 30% of the final-exam component. The final-exam component is 50% of the course grade, so the project corresponds to 15% of the overall course grade, based on the supplied outline. The project is planned for presentation in Week 14; the instructor may change the schedule or outline.
