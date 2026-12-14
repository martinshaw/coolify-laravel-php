Based on https://github.com/martinshaw/coolify-laravel-go and https://github.com/martinshaw/coolify-laravel-rust, plan and build the classic PHP equivalent.

The example project will not be a refactoring of existing example-app code. Instead, delete the directory (if present), use the Laravel installer with the `--php` option (or none if default) to scaffold a new Laravel application. Then build a new example application which has the same features as the example-app in coolify-laravel-go. Views and logic can be copied, but the actual implementation should be from scratch using Laravel PHP conventions.

Then the Coolify configuration of the new monorepo should be re-written for the requirements of a typical Laravel PHP application. Ensure that all readme files etc. are updated with original instructions. Ensure the gitignore is re-created appropriately for the new projects. Use the synced GitHub repo with branches and PRs as source control.

Use https://laravel.com/php for documentation and reference for a Laravel for PHP application.

Then branch, add all, commit, push, PR, merge.
