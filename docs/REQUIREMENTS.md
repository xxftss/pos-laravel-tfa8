# TFA8 requirement mapping

| Requirement | Implementation |
| --- | --- |
| Continue TFA5–TFA7 POS | Preserved customer/user-directory fields, validation, prepared avatars and placeholder |
| Single customer resource route | Route::resource('customers', CustomerController::class) |
| Single user resource route | Route::resource('users', UserController::class) |
| Conventional resource controllers | index/create/store/show/edit/update/destroy in both controllers |
| Breeze login/registration | Official Breeze Blade backend imported by setup; custom matching auth views |
| Protect both directories | Both resources inside one auth middleware group, including index/show and every mutation |
| Secure default auth | Standard Breeze hashing, sessions, throttle, logout and CSRF handling preserved |
| Logged-out/logged-in verification | Feature tests and paired manual screenshot steps |
| Raw project/database source | Finished GitHub source plus migrations/seeders; private export for hosting |
| README and live matching host | Complete setup/hosting guides and production packaging helper |

Login users and TFA7 POS directory users are separate models/tables so the old username/full_name/avatar schema remains intact while Breeze uses standard email/password credentials. The optional read-only SQLite importer transfers actual old POS records into a fresh empty target without modifying the original project.
