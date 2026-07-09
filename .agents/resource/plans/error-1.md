# Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException - Method Not Allowed

The POST method is not supported for route /. Supported methods: GET, HEAD.

PHP 8.4.21
Laravel 13.18.1
127.0.0.1:8000

## Stack Trace

0 - vendor\laravel\framework\src\Illuminate\Routing\AbstractRouteCollection.php:130
1 - vendor\laravel\framework\src\Illuminate\Routing\AbstractRouteCollection.php:115
2 - vendor\laravel\framework\src\Illuminate\Routing\AbstractRouteCollection.php:41
3 - vendor\laravel\framework\src\Illuminate\Routing\RouteCollection.php:207
4 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:777
5 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:764
6 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:753
7 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:200
8 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:180
9 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\TransformsRequest.php:21
10 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull.php:31
11 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
12 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\TransformsRequest.php:21
13 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\TrimStrings.php:51
14 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
15 - vendor\laravel\framework\src\Illuminate\Http\Middleware\ValidatePostSize.php:27
16 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
17 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance.php:109
18 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
19 - vendor\laravel\framework\src\Illuminate\Http\Middleware\HandleCors.php:61
20 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
21 - vendor\laravel\framework\src\Illuminate\Http\Middleware\TrustProxies.php:58
22 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
23 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\InvokeDeferredCallbacks.php:22
24 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
25 - vendor\laravel\framework\src\Illuminate\Http\Middleware\ValidatePathEncoding.php:28
26 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
27 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:137
28 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:175
29 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:144
30 - vendor\laravel\framework\src\Illuminate\Foundation\Application.php:1220
31 - public\index.php:20
32 - vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php:23

## Request

POST /

## Headers

- **host**: 127.0.0.1:8000
- **user-agent**: Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:152.0) Gecko/20100101 Firefox/152.0
- **accept**: text/html,application/xhtml+xml,application/xml;q=0.9,_/_;q=0.8
- **accept-language**: en-US,en;q=0.9
- **accept-encoding**: gzip, deflate, br, zstd
- **content-type**: application/x-www-form-urlencoded
- **content-length**: 47
- **origin**: http://127.0.0.1:8000
- **connection**: keep-alive
- **referer**: http://127.0.0.1:8000/
- **cookie**: XSRF-TOKEN=eyJpdiI6IndvdnRqNTRRUDVhQmcvYXFBZ3lNWEE9PSIsInZhbHVlIjoic2JveGR6eWJNdkpsM1JEU1NpK1h4SDRoSk8xWDkxcWJIbjJjWXZVMEx6aWtNMEliZ3ptTm5uV0lQaWttSUgzblB3Zm1uck1xb3l6c29PTkwyQWs3QWlOODNqamJMZ3hCaVpWcGxoSUV5QnlJanh2ZWJMK3NVcDhmMzZYbzZFSksiLCJtYWMiOiI0YWExOTJiMzkwYzZmNzllNjNiMzY1NmYxMzg5YzU2NzMwZDQ5MjBhOWFmNGZhZTJhNjQzODFjMjkxYzBhNDY5IiwidGFnIjoiIn0%3D; next-dbm-wms-session=eyJpdiI6IlVrbU5LbGVUN205b1JlUmxPTXEvaEE9PSIsInZhbHVlIjoiV1JweVo3OGgxSkpocDNMN09GRkd1WGZLNEpSaFB1dEhTQ1Q4WDlCMUlveDhUL3hJUkpTMmpCRnhGdXdpVkd5TXA5OXZieVNLZjNEUEZrdjRkei8xb1VsVDQvKzhnRTZ0ekRGR2ZVMks0bmJjMkV6elpjajFVMnJRWjNSL1l0QnciLCJtYWMiOiJjMzc2NzFjNTAwM2E1NjlmYWNlNWMwZTRhMTE2OTFiNmUzZjBhMmM2ODBkNjdkMTQxNDQzMGI5ZTBjOGFjNGE1IiwidGFnIjoiIn0%3D
- **upgrade-insecure-requests**: 1
- **sec-fetch-dest**: document
- **sec-fetch-mode**: navigate
- **sec-fetch-site**: same-origin
- **sec-fetch-user**: ?1
- **priority**: u=0, i

## Route Context

No routing data available.

## Route Parameters

No route parameter data available.

## Database Queries

No database queries detected.
