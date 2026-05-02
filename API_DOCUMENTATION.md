# API Documentation

Base URL from `.env`:

```http
http://labbaik.test/api
```

Use JSON headers:

```http
Accept: application/json
Content-Type: application/json
```

For protected endpoints:

```http
Authorization: Bearer {token}
```

## Common Error Responses

Unauthenticated request, `401`:

```json
{
  "message": "Unauthenticated."
}
```

Validation error, `422`:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field": [
      "Error message."
    ]
  }
}
```

Missing route model, for example invalid challenge id, `404`:

```json
{
  "message": "No query results for model [App\\Models\\Challenge] 123"
}
```

## Auth

### Register

```http
POST /auth/register
```

Request:

```json
{
  "name": "Ali",
  "phone": "9876543210",
  "email": "ali@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "address": "Mumbai",
  "pincode": "400001",
  "daily_goal": 100
}
```

Validation:

| Field | Required | Rules |
| --- | --- | --- |
| `name` | Yes | string, max 255 |
| `phone` | Yes | string, max 20, unique in `users.phone` |
| `email` | No | nullable, email, max 255, unique in `users.email` |
| `password` | Yes | confirmed, min 8 |
| `password_confirmation` | Yes | must match `password` |
| `address` | No | nullable, string, max 255 |
| `pincode` | No | nullable, string, max 20 |
| `daily_goal` | No | integer, min 1, max 100000 |
| `device_name` | No | nullable, string, max 255 |

Success, `200`:

```json
{
  "message": "OTP sent successfully.",
  "otp_token": "plain-registration-otp-token"
}
```

This endpoint sends the registration OTP to the provided phone number. The current development/mock OTP is `0303`. The user is not created until the OTP is verified.

Error cases:

- `422` if required fields are missing.
- `422` if phone or email already exists.
- `422` if password is shorter than 8 characters or confirmation does not match.
- `422` if `daily_goal` is outside `1` to `100000`.

### Verify Registration OTP

```http
POST /auth/register/verify-otp
```

Request:

```json
{
  "otp_token": "plain-registration-otp-token",
  "otp": "0303"
}
```

Validation:

| Field | Required | Rules |
| --- | --- | --- |
| `otp_token` | Yes | string |
| `otp` | Yes | string, exactly 4 characters |

Success, `201`:

```json
{
  "message": "Registration successful.",
  "user": {
    "id": 1,
    "name": "Ali",
    "phone": "9876543210",
    "email": "ali@example.com",
    "address": "Mumbai",
    "pincode": "400001",
    "avatar": null,
    "total_count": 0,
    "streak": 0,
    "daily_goal": 100,
    "last_active_date": null,
    "created_at": "2026-05-02T00:00:00.000000Z",
    "updated_at": "2026-05-02T00:00:00.000000Z"
  },
  "token": "1|plain-text-token"
}
```

Error cases:

- `422` if `otp_token` is invalid or expired.
- `422` if `otp` is incorrect.
- `422` if phone or email was registered after OTP was requested but before verification.

### Forgot Password

```http
POST /auth/password/forgot
```

Request:

```json
{
  "phone": "9876543210"
}
```

Validation:

| Field | Required | Rules |
| --- | --- | --- |
| `phone` | Yes | string, max 20, exists in `users.phone` |

Success, `200`:

```json
{
  "message": "OTP sent successfully.",
  "otp_token": "plain-password-reset-otp-token"
}
```

This endpoint sends the password reset OTP to the provided phone number. The current development/mock OTP is `0303`.

Error cases:

- `422` if phone is missing.
- `422` if phone does not exist.

### Reset Password

```http
POST /auth/password/reset
```

Request:

```json
{
  "otp_token": "plain-password-reset-otp-token",
  "otp": "0303",
  "password": "new-password123",
  "password_confirmation": "new-password123"
}
```

Validation:

| Field | Required | Rules |
| --- | --- | --- |
| `otp_token` | Yes | string |
| `otp` | Yes | string, exactly 4 characters |
| `password` | Yes | confirmed, min 8 |
| `password_confirmation` | Yes | must match `password` |

Success, `200`:

```json
{
  "message": "Password reset successful."
}
```

Error cases:

- `422` if `otp_token` is invalid or expired.
- `422` if `otp` is incorrect.
- `422` if password is shorter than 8 characters or confirmation does not match.

### Login

```http
POST /auth/login
```

Request:

```json
{
  "phone": "9876543210",
  "password": "password123",
  "device_name": "mobile",
  "fcm_token": "firebase-cloud-messaging-token"
}
```

Validation:

| Field | Required | Rules |
| --- | --- | --- |
| `phone` | Yes | string, max 20 |
| `password` | Yes | string |
| `device_name` | No | nullable, string, max 255 |
| `fcm_token` | No | nullable, string, max 4096 |

Success, `200`:

```json
{
  "message": "Login successful.",
  "user": {
    "id": 1,
    "name": "Ali",
    "phone": "9876543210",
    "email": "ali@example.com",
    "address": "Mumbai",
    "pincode": "400001",
    "avatar": null,
    "total_count": 0,
    "streak": 0,
    "daily_goal": 100,
    "fcm_token": "firebase-cloud-messaging-token",
    "language_preference": "english",
    "last_active_date": null,
    "created_at": "2026-05-02T00:00:00.000000Z",
    "updated_at": "2026-05-02T00:00:00.000000Z"
  },
  "token": "2|plain-text-token"
}
```

Wrong credentials, `422`:

```json
{
  "message": "The provided credentials are incorrect.",
  "errors": {
    "phone": [
      "The provided credentials are incorrect."
    ]
  }
}
```

Other error cases:

- `422` if phone or password is missing.

### Logout

```http
POST /auth/logout
```

Authentication: required.

Request: no body.

This endpoint clears the authenticated user's stored `fcm_token`.

Success, `200`:

```json
{
  "message": "Logged out."
}
```

Error cases:

- `401` if token is missing or invalid.

### Update FCM Token

```http
POST /auth/fcm-token
```

Authentication: required.

Request:

```json
{
  "fcm_token": "refreshed-firebase-cloud-messaging-token"
}
```

Validation:

| Field | Required | Rules |
| --- | --- | --- |
| `fcm_token` | Yes | string, max 4096 |

Success, `200`:

```json
{
  "message": "FCM token updated successfully.",
  "user": {
    "id": 1,
    "name": "Ali",
    "phone": "9876543210",
    "email": "ali@example.com",
    "address": "Mumbai",
    "pincode": "400001",
    "avatar": null,
    "total_count": 0,
    "streak": 0,
    "daily_goal": 100,
    "fcm_token": "refreshed-firebase-cloud-messaging-token",
    "last_active_date": null,
    "created_at": "2026-05-02T00:00:00.000000Z",
    "updated_at": "2026-05-02T00:00:00.000000Z"
  }
}
```

Error cases:

- `401` if token is missing or invalid.
- `422` if `fcm_token` is missing or longer than 4096 characters.

## User

### Get Current User

```http
GET /user
```

Authentication: required.

Success, `200`:

```json
{
  "user": {
    "id": 1,
    "name": "Ali",
    "phone": "9876543210",
    "email": "ali@example.com",
    "address": "Mumbai",
    "pincode": "400001",
    "avatar": null,
    "total_count": 0,
    "streak": 0,
    "daily_goal": 100,
    "fcm_token": "firebase-cloud-messaging-token",
    "last_active_date": null,
    "created_at": "2026-05-02T00:00:00.000000Z",
    "updated_at": "2026-05-02T00:00:00.000000Z"
  }
}
```

Error cases:

- `401` if token is missing or invalid.

### Update Profile

```http
POST /update-profile
```

Authentication: required.

Content type: `multipart/form-data` when uploading `avatar`; JSON can be used when no file is sent.

Request:

```json
{
  "name": "Updated Name",
  "email": "updated@example.com",
  "phone": "9876543211",
  "address": "Updated address",
  "pincode": "400002",
  "daily_goal": 500,
  "language_preference": "urdu"
}
```

Multipart request can also include:

```text
avatar: image file
```

Validation:

| Field | Required | Rules |
| --- | --- | --- |
| `name` | No | sometimes, string, max 255 |
| `email` | No | sometimes, nullable, email, max 255, unique except current user |
| `phone` | No | sometimes, string, max 20, unique except current user |
| `address` | No | sometimes, nullable, string, max 255 |
| `pincode` | No | sometimes, nullable, string, max 20 |
| `avatar` | No | sometimes, nullable, image, max 5120 KB |
| `daily_goal` | No | sometimes, integer, min 1, max 100000 |
| `language_preference` | No | sometimes, one of `english`, `hindi`, `urdu`, `arabic` |

Success, `200`:

```json
{
  "message": "Profile updated.",
  "user": {
    "id": 1,
    "name": "Updated Name",
    "phone": "9876543211",
    "email": "updated@example.com",
    "address": "Updated address",
    "pincode": "400002",
    "avatar": "avatars/file.jpg",
    "total_count": 0,
    "streak": 0,
    "daily_goal": 500,
    "language_preference": "urdu",
    "last_active_date": null,
    "created_at": "2026-05-02T00:00:00.000000Z",
    "updated_at": "2026-05-02T00:00:00.000000Z"
  }
}
```

Error cases:

- `401` if token is missing or invalid.
- `422` if email or phone already belongs to another user.
- `422` if avatar is not an image or is larger than 5120 KB.
- `422` if `daily_goal` is outside `1` to `100000`.
- `422` if `language_preference` is not one of `english`, `hindi`, `urdu`, `arabic`.

### Update Language Preference

```http
POST /user/language-preference
```

Authentication: required.

Request:

```json
{
  "language_preference": "arabic"
}
```

Validation:

| Field | Required | Rules |
| --- | --- | --- |
| `language_preference` | Yes | one of `english`, `hindi`, `urdu`, `arabic` |

Success, `200`:

```json
{
  "message": "Language preference updated.",
  "user": {
    "id": 1,
    "name": "Ali",
    "phone": "9876543210",
    "email": "ali@example.com",
    "address": "Mumbai",
    "pincode": "400001",
    "avatar": null,
    "total_count": 0,
    "streak": 0,
    "daily_goal": 100,
    "language_preference": "arabic",
    "last_active_date": null,
    "created_at": "2026-05-02T00:00:00.000000Z",
    "updated_at": "2026-05-02T00:00:00.000000Z"
  }
}
```

Error cases:

- `401` if token is missing or invalid.
- `422` if `language_preference` is missing or not one of `english`, `hindi`, `urdu`, `arabic`.

## Counter

### Increment Counter

```http
POST /counter/increment
```

Authentication: required.

Request:

```json
{
  "count": 10,
  "zikr_type": "SubhanAllah"
}
```

Validation:

| Field | Required | Rules |
| --- | --- | --- |
| `count` | No | nullable, integer, min 1, max 1000. Defaults to `1` |
| `zikr_type` | No | nullable, string, max 255 |

Success, `200`:

```json
{
  "message": "Counter updated.",
  "count": {
    "id": 1,
    "user_id": 1,
    "date": "2026-05-02T00:00:00.000000Z",
    "count": 10,
    "manual_count": 0,
    "created_at": "2026-05-02T00:00:00.000000Z",
    "updated_at": "2026-05-02T00:00:00.000000Z"
  },
  "today_total": 10,
  "total_count": 10,
  "streak": 1
}
```

Behavior:

- Creates today's `counts` row if it does not exist.
- Adds `count` to today's `count`.
- Adds `count` to user's lifetime `total_count`.
- Updates user's streak.
- Creates a `zikr_sessions` row if `zikr_type` is provided.

Error cases:

- `401` if token is missing or invalid.
- `422` if `count` is less than `1`, greater than `1000`, or not an integer.
- `422` if `zikr_type` is longer than 255 characters.

### Reset Today Counter

```http
POST /counter/reset
```

Authentication: required.

Request: no body.

Success, `200`:

```json
{
  "message": "Today's counter reset.",
  "count": {
    "id": 1,
    "user_id": 1,
    "date": "2026-05-02T00:00:00.000000Z",
    "count": 0,
    "manual_count": 0,
    "created_at": "2026-05-02T00:00:00.000000Z",
    "updated_at": "2026-05-02T00:00:00.000000Z"
  }
}
```

Behavior:

- Creates today's `counts` row if it does not exist.
- Resets only today's `count` to `0`.
- Does not reset `manual_count`.
- Does not reduce user's lifetime `total_count`.

Error cases:

- `401` if token is missing or invalid.

### Get Today Counter

```http
GET /counter/today
```

Authentication: required.

Success, `200`:

```json
{
  "count": {
    "id": 1,
    "user_id": 1,
    "date": "2026-05-02T00:00:00.000000Z",
    "count": 20,
    "manual_count": 5,
    "created_at": "2026-05-02T00:00:00.000000Z",
    "updated_at": "2026-05-02T00:00:00.000000Z"
  },
  "today_total": 25,
  "daily_goal": 100,
  "streak": 1
}
```

Behavior:

- Creates today's `counts` row if it does not exist.
- `today_total` is `count + manual_count`.

Error cases:

- `401` if token is missing or invalid.

## Manual Entry

### Create Manual Entry

```http
POST /manual-entry
```

Authentication: required.

Content type: `multipart/form-data` when uploading `image`; JSON can be used when no file is sent.

Request:

```json
{
  "count": 500
}
```

Multipart request can also include:

```text
image: image file
```

Validation:

| Field | Required | Rules |
| --- | --- | --- |
| `count` | Yes | integer, min 1, max 1000000 |
| `image` | No | nullable, image, max 5120 KB |

Success, `201`:

```json
{
  "message": "Manual entry submitted for review.",
  "entry": {
    "id": 1,
    "user_id": 1,
    "count": 500,
    "image": "manual-entries/file.jpg",
    "status": "pending",
    "created_at": "2026-05-02T00:00:00.000000Z",
    "updated_at": "2026-05-02T00:00:00.000000Z"
  }
}
```

Behavior:

- Creates a manual entry with `status` set to `pending`.
- Does not immediately add the manual count to today's total.

Error cases:

- `401` if token is missing or invalid.
- `422` if `count` is missing, less than `1`, greater than `1000000`, or not an integer.
- `422` if `image` is not an image or is larger than 5120 KB.

## Challenges

### List Active Challenges

```http
GET /challenges
```

Authentication: required.

Success, `200`:

```json
{
  "challenges": [
    {
      "id": 1,
      "title": "Ramadan Challenge",
      "description": "Complete daily zikr",
      "category": "zikr",
      "target_count": 10000,
      "banner": null,
      "start_date": "2026-05-01T00:00:00.000000Z",
      "end_date": "2026-05-30T00:00:00.000000Z",
      "created_at": "2026-05-01T00:00:00.000000Z",
      "updated_at": "2026-05-01T00:00:00.000000Z",
      "users_count": 12,
      "users": []
    }
  ]
}
```

If the current user has joined a challenge, the `users` array contains only the current user and includes pivot data:

```json
{
  "id": 1,
  "name": "Ali",
  "pivot": {
    "challenge_id": 1,
    "user_id": 1,
    "progress": 250,
    "joined_at": "2026-05-02 10:00:00"
  }
}
```

Behavior:

- Returns only active challenges where `start_date <= today` and `end_date >= today`.
- Orders challenges by `end_date`.
- Includes `users_count`.
- Includes current user relation only when the current user has joined.

Error cases:

- `401` if token is missing or invalid.

### Get Challenge Details

```http
GET /challenge/{challenge}
```

Authentication: required.

Path parameters:

| Parameter | Description |
| --- | --- |
| `challenge` | Challenge id |

Success when user has joined, `200`:

```json
{
  "challenge": {
    "id": 1,
    "title": "Ramadan Challenge",
    "description": "Complete daily zikr",
    "category": "zikr",
    "target_count": 10000,
    "banner": null,
    "start_date": "2026-05-01T00:00:00.000000Z",
    "end_date": "2026-05-30T00:00:00.000000Z",
    "created_at": "2026-05-01T00:00:00.000000Z",
    "updated_at": "2026-05-01T00:00:00.000000Z",
    "users_count": 12,
    "users": [
      {
        "id": 1,
        "name": "Ali",
        "phone": "9876543210",
        "email": "ali@example.com",
        "pivot": {
          "challenge_id": 1,
          "user_id": 1,
          "progress": 250,
          "joined_at": "2026-05-02 10:00:00"
        }
      }
    ]
  },
  "joined": true,
  "progress": 250
}
```

Success when user has not joined, `200`:

```json
{
  "challenge": {
    "id": 1,
    "title": "Ramadan Challenge",
    "users_count": 12,
    "users": []
  },
  "joined": false,
  "progress": 0
}
```

Error cases:

- `401` if token is missing or invalid.
- `404` if challenge id does not exist.

### Join Challenge

```http
POST /challenge/join
```

Authentication: required.

Request:

```json
{
  "challenge_id": 1
}
```

Validation:

| Field | Required | Rules |
| --- | --- | --- |
| `challenge_id` | Yes | integer, exists in `challenges.id` |

Success, `200`:

```json
{
  "message": "Joined challenge.",
  "challenge_id": 1
}
```

Behavior:

- Adds the user to the challenge if not already joined.
- Keeps existing challenge membership if already joined.
- Sets `joined_at` when the membership is first created.
- Allows joining any existing challenge, not only active challenges.

Error cases:

- `401` if token is missing or invalid.
- `422` if `challenge_id` is missing, not an integer, or does not exist.

## Competitions

Supported competition types are `zikar`, `roza`, `quran`, `namaz`, `hajj`, and `zakat`. Right now only `zikar` can be created, joined, and updated.

### List Competitions

```http
GET /competitions
```

Authentication: required.

Success, `200`:

```json
{
  "competitions": [
    {
      "id": 1,
      "created_by": 1,
      "type": "zikar",
      "name": "Ramadan Zikar",
      "title": "Daily Zikar Competition",
      "sub_title": "Complete your daily zikar",
      "background_image": "https://example.com/zikar.jpg",
      "about": "A daily zikar competition.",
      "start_date": "2026-05-01T00:00:00.000000Z",
      "end_date": "2026-05-30T00:00:00.000000Z",
      "last_day_of_join": "2026-05-10T00:00:00.000000Z",
      "total_goal": 10000,
      "daily_goal": 500,
      "is_enabled": true,
      "users_count": 12,
      "joined": true,
      "zikar_total": 12500
    }
  ]
}
```

### Create Competition

```http
POST /competitions
```

Authentication: required. User must have `is_admin = true`.

Request:

```json
{
  "type": "zikar",
  "name": "Ramadan Zikar",
  "title": "Daily Zikar Competition",
  "sub_title": "Complete your daily zikar",
  "background_image": "https://example.com/zikar.jpg",
  "about": "A daily zikar competition.",
  "start_date": "2026-05-01",
  "end_date": "2026-05-30",
  "last_day_of_join": "2026-05-10",
  "total_goal": 10000,
  "daily_goal": 500,
  "is_enabled": true
}
```

Success, `201`:

```json
{
  "message": "Competition created.",
  "competition": {
    "id": 1,
    "type": "zikar",
    "name": "Ramadan Zikar",
    "start_date": "2026-05-01T00:00:00.000000Z",
    "end_date": "2026-05-30T00:00:00.000000Z",
    "last_day_of_join": "2026-05-10T00:00:00.000000Z",
    "total_goal": 10000,
    "daily_goal": 500,
    "is_enabled": true
  }
}
```

Error cases:

- `403` if the authenticated user is not admin.
- `422` if `type` is not `zikar`.
- `422` if `end_date` is before `start_date`.
- `422` if `last_day_of_join` is before `start_date` or after `end_date`.

### Get Competition Details

```http
GET /competitions/{competition}
```

Authentication: required.

Success, `200`:

```json
{
  "competition": {
    "id": 1,
    "type": "zikar",
    "name": "Ramadan Zikar",
    "start_date": "2026-05-01T00:00:00.000000Z",
    "end_date": "2026-05-30T00:00:00.000000Z",
    "last_day_of_join": "2026-05-10T00:00:00.000000Z",
    "total_goal": 10000,
    "daily_goal": 500,
    "users_count": 12
  },
  "joined": true,
  "zikar_total": 12500,
  "user_zikar_total": 300
}
```

### List Joined Competitions

```http
GET /competitions/joined
```

Authentication: required.

Success, `200`:

```json
{
  "competitions": [
    {
      "id": 1,
      "created_by": 1,
      "type": "zikar",
      "name": "Ramadan Zikar",
      "title": "Daily Zikar Competition",
      "start_date": "2026-05-01T00:00:00.000000Z",
      "end_date": "2026-05-30T00:00:00.000000Z",
      "last_day_of_join": "2026-05-10T00:00:00.000000Z",
      "total_goal": 10000,
      "daily_goal": 500,
      "is_enabled": true,
      "users_count": 12,
      "joined": true,
      "zikar_total": 12500,
      "pivot": {
        "user_id": 2,
        "competition_id": 1,
        "joined_at": "2026-05-03 10:00:00"
      }
    }
  ]
}
```

Behavior:

- Returns only competitions joined by the authenticated user.
- Returns only enabled competitions.

### Get Competition Summary

```http
GET /competitions/{competition}/summary
```

Authentication: required. User must have joined the competition.

Success, `200`:

```json
{
  "competition_id": 1,
  "joined": true,
  "daily_progress": {
    "current": 600,
    "total": 500
  },
  "total_goal": {
    "achieved": 2099,
    "total": 10000
  },
  "streak": 2
}
```

Behavior:

- `daily_progress.current` is today's zikar count for this user in this competition.
- `daily_progress.total` is the competition `daily_goal`.
- `total_goal.achieved` is this user's total zikar count in this competition.
- `total_goal.total` is the competition `total_goal`.
- `streak` is consecutive days ending today where the user reached at least the competition `daily_goal`.

Error cases:

- `403` if the user has not joined the competition.
- `404` if competition id does not exist.

### Join Competition

```http
POST /competitions/{competition}/join
```

Authentication: required.

Success, `200`:

```json
{
  "message": "Joined competition.",
  "competition_id": 1
}
```

Behavior:

- Any authenticated user can join an enabled `zikar` competition.
- Users can join only on or before `last_day_of_join`.
- Calling join more than once keeps the existing membership.

### Add Daily Competition Zikar

```http
POST /competitions/{competition}/zikar
```

Authentication: required. User must have joined the competition.

Request:

```json
{
  "count": 100
}
```

Success, `200`:

```json
{
  "message": "Competition zikar updated.",
  "entry": {
    "competition_id": 1,
    "user_id": 2,
    "date": "2026-05-03",
    "count": 100
  },
  "competition_zikar_total": 12500
}
```

Behavior:

- Stores one zikar row per user, competition, and date.
- Multiple submissions on the same day add to that daily row.

Error cases:

- `403` if the user has not joined the competition.
- `422` if `count` is missing or outside `1` to `100000`.
