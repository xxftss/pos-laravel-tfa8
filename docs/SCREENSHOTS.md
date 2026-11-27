# Suggested TFA8 evidence

The handout explicitly asks for raw-source GitHub and live hosted links. These screenshots are suggested supporting evidence; use any exact count/format your instructor separately requires.

Press Windows+Shift+S, select the area, paste into Paint with Ctrl+V and save PNGs. Keep browser URLs visible and store evidence privately outside the source project.

| Screenshot | Evidence |
| --- | --- |
| 01 Tests | Passing feature-test summary |
| 02 Customer routes | route:list --path=customers -v showing all seven resource actions and auth |
| 03 User routes | route:list --path=users -v showing all seven actions and auth |
| 04 Route source | One Route::resource line per directory inside the auth group |
| 05 Guest customer access | /customers requires login while logged out |
| 06 Guest user access | /users requires login while logged out |
| 07 Logged-in customers | The SAME customer URL opens with a signed-in session |
| 08 Logged-in users | The SAME user URL opens with a signed-in session |
| 09 Validation | Required/invalid customer fields; duplicate username |
| 10 CRUD | Create, detail, prefilled edit, saved edit and delete on demo records |
| 11 Avatar | Prepared avatar and placeholder in the protected user listing |
| 12 Logout | Protected route requires login again after logout |
| 13 GitHub | Raw folders, resource controllers, auth source and composer.lock |
| 14 Hosted | Real domain demonstrating guest redirect then authenticated access |

Do not screenshot .env, passwords, password-reset links or application keys. Delete only your disposable demonstration records during CRUD evidence collection.
