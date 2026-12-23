<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value sets the name of your application, which is used in system
    | notifications, UI elements, and logs where an application name is needed.
    |
    */

    "name" => env("APP_NAME", "Doppar"),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | Defines the current environment of the application (e.g., "local",
    | "production", "staging"). This setting affects configurations such as
    | logging and error handling. It should be set in the "env.toml" file.
    |
    */

    "env" => env("APP_ENV", "local"),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When enabled, the application displays detailed error messages with stack
    | traces. In production, this should be disabled to prevent exposing
    | sensitive information to users.
    |
    */

    "debug" => env("APP_DEBUG", false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | The base URL of your application. This is used for generating proper URLs
    | in console commands, links, and redirections. Ensure this matches your
    | deployed application's domain.
    |
    */

    "url" => env("APP_URL", "http://localhost"),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions. The timezone
    | is set to "UTC" by default as it is suitable for most use cases.
    |
    */

    "timezone" => env("APP_TIMEZONE", "UTC"),

    /*
    |--------------------------------------------------------------------------
    | Sensitive Input Exclusions
    |--------------------------------------------------------------------------
    |
    | Define the list of sensitive input fields that should never be stored
    | in the session. This helps protect sensitive data such as passwords
    | from being exposed or persisted.
    |
    */
    "exclude_sensitive_input" => [
        'password',
        '_insight_redirect_chain'
    ],

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | Specifies the default language/locale for the application, used by
    | translation and localization services. Set this to match the primary
    | language of your application.
    |
    */

    "locale" => env("APP_LOCALE", "en"),
    "fallback_locale" => env("APP_FALLBACK_LOCALE", "en"),

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is used for encrypting sensitive data within the application.
    | It should be a randomly generated 32-character string. Do not expose
    | this key publicly. Ensure it is set in the "env.toml" file.
    |
    */

    "cipher" => "AES-256-CBC",

    "key" => env("APP_KEY"),

    /*
    |--------------------------------------------------------------------------
    | Application Launchers
    |--------------------------------------------------------------------------
    |
    | Here we register all of the application's launchers. These launchers
    | bootstrap core application services and register important bindings. Launchers
    | are loaded in the order they are listed below.
    |
    | The launchers of installed packages are found automatically and load before
    | these, so a launcher listed here can replace the services of a package.
    |
    */
    "launchers" => [
        App\Launchers\AppLauncher::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Class Aliases
    |--------------------------------------------------------------------------
    |
    | This array of class aliases allows you to use Doppar's facade classes
    | with simple, memorable names instead of full namespace paths. Aliases
    | provide convenient static interfaces to key application services.
    |
    | Why Doppar uses aliases:
    | - Provides clean, expressive syntax throughout your application
    | - Maintains consistency with common PHP framework conventions
    | - Offers easy access to frequently used services
    | - Abstracts complex instantiation logic behind simple static calls
    |
    */
    "aliases" => [
        "Application" => \Phaseolies\Application::class,
        "Auth" => \Phaseolies\Support\Facades\Auth::class,
        "Config" => \Phaseolies\Support\Facades\Config::class,
        "Crypt" => \Phaseolies\Support\Facades\Crypt::class,
        "Mail" => \Phaseolies\Support\Facades\Mail::class,
        "Response" => \Phaseolies\Http\Response::class,
        "Route" => \Phaseolies\Support\Facades\Route::class,
        "Session" => \Phaseolies\Support\Facades\Session::class,
        "URL" => \Phaseolies\Support\Facades\URL::class,
        "Storage" => \Phaseolies\Support\Facades\Storage::class,
        "Cookie" => \Phaseolies\Support\Facades\Cookie::class,
        "Cache" => \Phaseolies\Support\Facades\Cache::class,
        "Request" => \Phaseolies\Http\Request::class,
    ],
];
