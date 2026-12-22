<?php

namespace VinkiusLabs\LaravelPageSpeed\Test\Middleware;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use VinkiusLabs\LaravelPageSpeed\Middleware\MinifyJson;
use VinkiusLabs\LaravelPageSpeed\Test\TestCase;

class MinifyJsonTest extends TestCase
{
    protected function getMiddleware()
    {
        $this->middleware = new MinifyJson();
    }

    public function test_minifies_valid_json(): void
    {
        $this->assertSame('{"a":1,"b":[1,2]}', $this->middleware->apply("{\n  \"a\": 1,\n  \"b\": [1, 2]\n}"));
    }

    public function test_returns_invalid_json_unchanged(): void
    {
        $buffer = "{ \"a\": 1,";

        $this->assertSame($buffer, $this->middleware->apply($buffer));
    }

    public function test_keeps_empty_objects_as_objects(): void
    {
        $this->assertSame('{"a":{},"b":[]}', $this->middleware->apply("{\n  \"a\": {},\n  \"b\": []\n}"));
    }

    public function test_handle_minifies_json_response(): void
    {
        $response = new Response("{\n  \"a\": 1\n}", 200, ['Content-Type' => 'application/json']);

        $result = $this->middleware->handle(new Request(), function () use ($response) {
            return $response;
        });

        $this->assertSame('{"a":1}', $result->getContent());
    }
}
