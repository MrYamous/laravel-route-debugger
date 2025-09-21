# Laravel Route Debugger

A Laravel package that provides console commands to inspect and debug your application routes.  

This package is inspired by [Symfony router commands](https://symfony.com/doc/current/routing.html#debugging-routes) and improves on Laravel’s built-in `route:list` by offering focused debugging tools.

---

## Features

- 🔍 **Route matching**: Check if a given URI matches a route, with optional HTTP method filtering  
- 🧭 **Detailed inspection**: Display route details (path, methods, controller, middlewares) for a specific route by name  
- ⚡ **Fast and lightweight**: Built on Laravel’s `Route` facade for minimal overhead  
- 🎨 **Readable output**: Clean, formatted console output for faster debugging  

---

## Usage

### Match a URI against your routes

Check if a given URI matches any of your routes:

```bash
php artisan route:match /users/5
php artisan route:match /users/5 --method=POST
```

### Show detailed information about a route

Display detailed information about a route by its name:

```bash
php artisan route:debug users.show
```

## License

This bundle is released under the MIT License. See the [LICENSE](LICENSE.md) file for details.

## Support

If you encounter any issues or have questions, please [open an issue](https://github.com/mryamous/laravel-route-debugger/issues) on GitHub.