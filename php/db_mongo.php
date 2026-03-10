<?php

class MongoDBConnection {
    private MongoDB\Driver\Manager $client;
    private string $dbName = 'user_profiles';

    public function __construct() {
        try {
            $mongoUri = getenv('MONGO_URI') ?: 'mongodb://127.0.0.1:27017';
            $this->client = new MongoDB\Driver\Manager($mongoUri);
        } catch (Throwable $e) {
            http_response_code(500);
            die('MongoDB connection failed.');
        }
    }

    public function getProfile(string $email): ?array {
        $query = new MongoDB\Driver\Query(
            ['email' => $email],
            ['limit' => 1, 'projection' => ['_id' => 0]]
        );

        $cursor = $this->client->executeQuery("{$this->dbName}.profiles", $query);
        $docs = $cursor->toArray();

        if (count($docs) === 0) {
            return null;
        }

        $doc = (array) $docs[0];

        return [
            'email' => $doc['email'] ?? $email,
            'age' => isset($doc['age']) ? (string) $doc['age'] : '',
            'dob' => (string) ($doc['dob'] ?? ''),
            'contact' => (string) ($doc['contact'] ?? ''),
        ];
    }

    public function upsertProfile(string $email, string $age, string $dob, string $contact): bool {
        $bulk = new MongoDB\Driver\BulkWrite();

        $profileData = [
            'email' => $email,
            'age' => $age === '' ? null : (int) $age,
            'dob' => $dob,
            'contact' => $contact,
            'updated_at' => date(DATE_ATOM),
        ];

        $bulk->update(
            ['email' => $email],
            ['$set' => $profileData],
            ['upsert' => true]
        );

        $result = $this->client->executeBulkWrite("{$this->dbName}.profiles", $bulk);

        return (
            $result->getUpsertedCount() > 0 ||
            $result->getMatchedCount() > 0 ||
            $result->getModifiedCount() > 0
        );
    }
}

$mongoDb = new MongoDBConnection();
