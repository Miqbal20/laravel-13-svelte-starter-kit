# PRD: Nova Starter

| Field   | Value           |
| ------- | --------------- |
| Author  | Iqbal           |
| Status  | Scope confirmed |
| Date    | 2026-12-27      |
| Version | 0.3             |

Related: [ERD](erd.md) · [Phases](phases.md) · Mockups: [landing](../design/landing/index.html), [login](../design/auth/login.html), [dashboard](../design/dashboard/dashboard.html), [projects](../design/dashboard/projects.html), [settings](../design/dashboard/settings.html)

## 1. Overview

**Nova** is a small starter application: a public landing page, a login page and an authenticated area with an overview, a projects list, settings and logout. The screens share a set of reusable components. Later projects copy and extend it.

Stack: Laravel 13, Inertia 3, Svelte 5, TypeScript, Tailwind 4, SQLite, Fortify, Pest. Interface languages: English (default) and Indonesian.

## 2. Problem

The repository holds the official Svelte starter kit as generated: a default welcome screen and a placeholder dashboard. Every new project would have to redo the same three screens first.

## 3. Goals and Success Metrics

| Goal                                              | Metric                                                                  |
| ------------------------------------------------- | ----------------------------------------------------------------------- |
| A visitor understands the app and can reach login | Login is one click from `/`                                             |
| A user can sign in and out                        | Login, redirect to `/dashboard` and logout are covered by passing tests |
| Screens match the design                          | The three screens follow the mockups at desktop and mobile widths       |
| The starter stays healthy                         | `composer ci:check` passes                                              |
| Usable on small screens                           | No horizontal page scroll at 360px width                                |

## 4. Non-Goals

- Real tasks, team or report data
- Roles, permissions, teams or multi-tenancy
- Public registration, two-factor authentication and passkeys (disabled)
- Demo account login and the "View demo dashboard" link
- Social login
- Translating the auth and settings screens in this step (they are translated when they are rebuilt)
- Translating server messages into Indonesian (validation and auth errors stay English)
- Workspace settings, notification preferences, profile photo and display name

## 5. Users

| User           | Need                                                                   |
| -------------- | ---------------------------------------------------------------------- |
| Visitor        | Learn what Nova is and find the login button                           |
| Signed-in user | See the dashboard and sign out safely                                  |
| Developer      | Clone the project and replace the sample dashboard data with real data |

Accounts are created by a seeder or by hand, because registration is disabled.

## 6. User Stories

- As a visitor, I want a landing page, so that I know what the app is and where to sign in.
- As a user, I want to log in with email and password, so that I can reach my dashboard.
- As a user, I want to reset a forgotten password, so that I can get back in.
- As a user, I want an overview after logging in, so that I see my workspace at a glance.
- As a user, I want to log out, so that nobody else can use my session on this device.

## 7. Functional Requirements

### Landing (`/`)

| ID  | Priority | Requirement                                                                             |
| --- | -------- | --------------------------------------------------------------------------------------- |
| L-1 | Must     | Follows the mockup: header, hero with product preview, features, call to action, footer |
| L-2 | Must     | "Log in", "Get started", "Start building" and "Create your workspace" lead to `/login`  |
| L-3 | Must     | A signed-in user sees a "Dashboard" link instead of the login links                     |
| L-4 | Should   | Responsive, with the navigation links hidden on small screens as in the mockup          |

### Login (`/login`)

| ID  | Priority | Requirement                                                                   |
| --- | -------- | ----------------------------------------------------------------------------- |
| A-1 | Must     | Follows the mockup: brand panel on large screens, form on the right           |
| A-2 | Must     | Sign in with email and password, with show/hide password                      |
| A-3 | Must     | Invalid credentials show an error and do not reveal whether the email exists  |
| A-4 | Must     | At most 5 attempts per minute per email and IP address                        |
| A-5 | Must     | Success redirects to the intended page, otherwise `/dashboard`                |
| A-6 | Should   | "Remember me" keeps the user signed in                                        |
| A-7 | Should   | "Forgot password?" opens the password reset flow                              |
| A-8 | Should   | "Explore Nova" leads to `/`; there is no sign-up link, passkey or demo button |

### Dashboard (`/dashboard`)

| ID  | Priority | Requirement                                                                                             |
| --- | -------- | ------------------------------------------------------------------------------------------------------- |
| D-1 | Must     | Only signed-in users with a verified email can open it                                                  |
| D-2 | Must     | Follows the mockup: sidebar, header, four metrics, activity chart, recent activity, projects table      |
| D-3 | Must     | Greeting and header show the signed-in user's name; the greeting follows the time of day                |
| D-4 | Must     | The profile menu shows the user's email and a "Log out" action that ends the session and returns to `/` |
| D-5 | Must     | Metrics, chart and activity use static sample data; the projects table and project total are real       |
| D-6 | Should   | On small screens the sidebar opens from a menu button                                                   |
| D-7 | Could    | Controls without a feature (search, notifications, "New project") are visual only                       |
| D-8 | Must     | The sidebar lists only Dashboard, Projects and Settings                                                 |
| D-9 | Should   | On large screens the sidebar can collapse to icons, and the choice is remembered                        |

### Shared components

| ID  | Priority | Requirement                                                                             |
| --- | -------- | --------------------------------------------------------------------------------------- |
| C-1 | Must     | The primary color and focus ring of the existing UI components use the Nova brand color |
| C-2 | Must     | Buttons come from one component with variants and sizes                                 |
| C-3 | Must     | One table component with search, status filter, pagination and an empty state           |
| C-4 | Must     | One modal component that traps focus and closes with Escape or the backdrop             |
| C-5 | Should   | Stat card, status badge and form section components for the repeated mockup patterns    |

### Language and theme

| ID  | Priority | Requirement                                                                |
| --- | -------- | -------------------------------------------------------------------------- |
| T-1 | Must     | A button switches between light and dark; the choice is remembered         |
| T-2 | Must     | Without a choice, the theme follows the operating system                   |
| I-1 | Must     | A button switches between English and Indonesian; the choice is remembered |
| I-2 | Must     | A missing translation fails the type check                                 |

### Projects (`/projects`)

| ID  | Priority | Requirement                                                                          |
| --- | -------- | ------------------------------------------------------------------------------------ |
| P-1 | Must     | Only signed-in users with a verified email can open it                               |
| P-2 | Must     | Follows the mockup: three summary cards and the projects table                       |
| P-3 | Must     | Search and status filter work on the user's projects, with an empty state            |
| P-4 | Should   | The table paginates                                                                  |
| P-5 | Must     | A user can create, view, edit and delete their own projects in dialogs               |
| P-6 | Must     | A user cannot see or change another user's projects                                  |
| P-7 | Should   | Projects are listed newest first, and a new one is shown on page one and highlighted |

### Settings (`/settings`)

| ID  | Priority | Requirement                                                                  |
| --- | -------- | ---------------------------------------------------------------------------- |
| S-1 | Must     | Profile and password settings follow the mockup's layout                     |
| S-2 | Must     | A user can update their name and email                                       |
| S-3 | Must     | A user can change their password after confirming the current one            |
| S-4 | Must     | Only fields that are really saved are shown                                  |
| S-5 | Must     | A user can see the recent sign-ins and changes on their account              |
| S-6 | Must     | A user can block an IP address from their own account and undo it            |
| S-7 | Must     | A General page sets the site title, meta description, meta keywords and logo |

The profile menu and logout are not drawn in the mockup, which shows a placeholder there.

## 8. Non-Functional Requirements

- **Security:** CSRF protection, hashed passwords, session ID regenerated on login and invalidated on logout.
- **Accessibility:** Keyboard operable, visible focus, labelled inputs and icon buttons.
- **Compatibility:** Current versions of Chrome, Edge, Firefox and Safari.
- **Maintainability:** Reuse components in `resources/js/components/ui`. Build with the project's Tailwind 4, not the CDN script used by the mockups.

## 9. User Flow

```mermaid
flowchart LR
    A[Landing /] -->|Log in| B[Login /login]
    B -->|valid credentials| C[Dashboard /dashboard]
    B -->|invalid credentials| B
    B -->|Forgot password| R[Password reset]
    R --> B
    C -->|Log out| A
    A -->|already signed in| C
```

## 10. Dependencies and Risks

- Mockups use Tailwind through a CDN with a v3-style config; the brand colors must be moved into the Tailwind 4 theme.
- Sample data on the dashboard can be mistaken for real data by a developer or end user.
- `MAIL_MAILER=log` by default, so password reset emails are written to the log, not sent.
- Disabling features makes some existing tests skip or need updates.

## 11. Decisions

| Topic                 | Decision                                             |
| --------------------- | ---------------------------------------------------- |
| Name and language     | Nova, English                                        |
| Dashboard content     | Match the mockup, with static sample data            |
| Registration          | Disabled                                             |
| Extra auth features   | Keep password reset; disable two-factor and passkeys |
| Demo account          | Removed from landing and login                       |
| Projects page         | Stored per user, managed in dialogs                  |
| Settings page         | New layout, limited to name, email and password      |
| Data table            | Own component, without a table library               |
| Dark mode             | Supported, with a toggle (replaces "light only")     |
| Languages             | English and Indonesian, without an i18n library      |
| Sidebar menu          | Dashboard, Projects and Settings only                |
| Projects access       | From the sidebar and the dashboard links             |
| Password confirmation | Asked in a dialog                                    |

## 12. Open Questions

- Keep "Delete account" from the starter kit on the new settings page? It is not in the mockup. Assumed: keep.
