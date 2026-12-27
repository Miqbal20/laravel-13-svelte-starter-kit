<?php

namespace App\Enums;

enum ActivityEvent: string
{
    case Login = 'login';
    case LoginFailed = 'login_failed';
    case Logout = 'logout';
    case ProfileUpdated = 'profile_updated';
    case PasswordChanged = 'password_changed';
    case PasswordReset = 'password_reset';
    case LoginBlocked = 'login_blocked';
    case IpBlocked = 'ip_blocked';
    case IpUnblocked = 'ip_unblocked';
    case SiteUpdated = 'site_updated';
}
