<?php

class RedisConnection {
    private Redis $redis;

    public function __construct() {
        try {
            $redisHost = getenv('REDIS_HOST') ?: '127.0.0.1';
            $redisPort = (int) (getenv('REDIS_PORT') ?: 6379);

            $this->redis = new Redis();
            $this->redis->connect($redisHost, $redisPort, 2.5);
        } catch (Throwable $e) {
            http_response_code(500);
            die('Redis connection failed.');
        }
    }

    public function setSession(string $email, string $token, int $ttl = 3600): bool {
        $key = "session_{$email}";
        return (bool) $this->redis->setex($key, $ttl, $token);
    }

    public function getSession(string $email): string|false {
        $key = "session_{$email}";
        return $this->redis->get($key);
    }

    public function verifySession(string $email, string $token): bool {
        $storedToken = $this->getSession($email);
        return is_string($storedToken) && hash_equals($storedToken, $token);
    }

    public function deleteSession(string $email): int {
        $key = "session_{$email}";
        return (int) $this->redis->del($key);
    }
}

$redisConn = new RedisConnection();
