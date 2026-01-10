## Steps

1. `composer create-project symfony/skeleton:"7.4.*" cookie_lifetime`
2. `composer require symfony/security-bundle` and `composer require --dev symfony/test-pack`
3. Configure `packages/framework.yaml`, add `DefaultController.php` and `DefaultControllerTest.php`

## Test

Test fails:
```sh
❯ php bin/phpunit
PHPUnit 12.5.4 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.3.6
Configuration: /home/user/DEV/cookie_lifetime/phpunit.dist.xml

F                                                                   1 / 1 (100%)

Time: 00:00.030, Memory: 22.00 MB

There was 1 failure:

1) App\Tests\DefaultControllerTest::testLifetime
Failed asserting that '0' is not equal to '0'.

/home/user/DEV/cookie_lifetime/tests/DefaultControllerTest.php:13
/home/user/DEV/cookie_lifetime/vendor/phpunit/phpunit/phpunit:104
```

Network call works:
```sh
❯ symfony server:start
❯ curl http://127.0.0.1:8000
10
```

Environment configuration is correct:
```sh
❯ php bin/console --env=test debug:config framework | grep -A5 session:
    session:
        cookie_lifetime: 10
        enabled: true
        storage_factory_id: session.storage.factory.mock_file
        cookie_secure: auto
        cookie_httponly: true
```
