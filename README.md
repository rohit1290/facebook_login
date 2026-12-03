# Facebook Login for Elgg 7

Sign in with Facebook, register with Facebook, and link/unlink a Facebook account from user settings.

## Setup
1. Create a Facebook app and add the *Facebook Login* product.
2. Enable the plugin and open its settings: it shows the exact **OAuth Redirect URI** and
   **Data Deletion Request Callback URL** to paste into the Facebook app.
3. Enter the App ID and App Secret. You can also set the Graph API version used by your app.

## Upgrading to 7.1
* Redirect URI is unchanged (`/facebook_login/login`).
* Existing links are looked up by Facebook ID and migrated to user metadata on the next successful Facebook login.
* Stored Facebook access tokens are deleted on that login. Nothing stores tokens any more.
* Behaviour change: a Facebook login whose email matches an *unlinked* account is refused by default
  (account-takeover protection). Users link Facebook from *Settings → Facebook Login*, or the admin can
  enable "link by email" (not recommended).
* Behaviour change: sessions are no longer forced "remember me", avatars are only imported when the user has none,
  and no password email is sent to new Facebook users.
