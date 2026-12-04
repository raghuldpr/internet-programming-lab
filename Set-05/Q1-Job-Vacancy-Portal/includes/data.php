<?php

final class LabData
{
    private const GUARD = "<?php http_response_code(404); exit; ?>\n";
    private string $file;

    public function __construct(private string $folder, private array $app)
    {
        $this->file = $folder . '/records.json.php';
    }

    public function read(): array
    {
        return $this->change(static function (array &$data): array { return $data; });
    }

    public function change(callable $operation): mixed
    {
        $lock = fopen($this->folder . '/records.lock', 'c');
        if (!$lock) {
            throw new RuntimeException('Cannot open storage lock');
        }
        try {
            if (!flock($lock, LOCK_EX)) {
                throw new RuntimeException('Cannot lock storage');
            }
            $raw = is_file($this->file) ? file_get_contents($this->file) : '';
            $new = trim((string) $raw) === '';
            if ($new) {
                $data = $this->seed();
            } else {
                $body = substr($raw, strlen(self::GUARD));
                $data = str_starts_with($raw, self::GUARD) ? json_decode($body, true) : null;
                if (!is_array($data) || !isset($data['accounts'], $data['records'])) {
                    throw new RuntimeException('Invalid local JSON');
                }
            }
            $before = $data;
            foreach ($this->app['sections'] as $section) {
                if (isset($section['tick'])) $section['tick']($data);
            }
            $result = $operation($data);
            if ($new || $before !== $data) {
                $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                $temporary = $this->file . '.tmp';
                if (file_put_contents($temporary, self::GUARD . $json) === false || !rename($temporary, $this->file)) {
                    throw new RuntimeException('Cannot save local JSON');
                }
            }
            return $result;
        } finally {
            fclose($lock);
        }
    }

    private function seed(): array
    {
        $data = ['accounts' => [], 'records' => []];
        foreach ($this->app['roles'] as $role) {
            $id = roleId($role);
            $data['accounts'][$id] = account($id, 'Demo ' . $role, 'LabDemo123', $role, 'Active');
        }
        foreach ($this->app['sections'] as $key => $section) {
            foreach ($section['seed'] ?? [] as $index => $row) {
                foreach ($row as &$value) {
                    if (is_string($value) && preg_match('/^@([+-]?\d+)d$/', $value, $match)) {
                        $value = date('Y-m-d', strtotime($match[1] . ' days'));
                    }
                }
                unset($value);
                $id = (string) ($row['id'] ?? ($key . '-' . ($index + 1)));
                $data['records'][$key][$id] = $row + [
                    'id' => $id, 'owner' => 'admin', 'created' => date('Y-m-d H:i:s')
                ];
            }
        }
        return $data;
    }
}
