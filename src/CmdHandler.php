<?php
namespace Zjk\CmdHandler;

class CmdHandler
{
    protected $progressTotal = 0;
    protected $progressCurrent = 0;

    public function title($title)
    {
        $line = str_repeat('=', strlen($title) + 8);

        echo PHP_EOL;
        echo $line . PHP_EOL;
        echo "=== {$title} ===" . PHP_EOL;
        echo $line . PHP_EOL;
    }

    public function step($message)
    {
        echo PHP_EOL;
        echo "[STEP] {$message}" . PHP_EOL;
    }

    public function info($message)
    {
        $this->colorPrint("[INFO] {$message}", '0');
    }

    public function success($message)
    {
        $this->colorPrint("[SUCCESS] {$message}", '32');
    }

    public function warning($message)
    {
        $this->colorPrint("[WARNING] {$message}", '33');
    }

    public function error($message)
    {
        $this->colorPrint("[ERROR] {$message}", '31');
    }

    public function ask($question)
    {
        echo $question . ': ';

        return trim(fgets(STDIN));
    }

    public function askInt($question)
    {
        while (true) {

            $value = $this->ask($question);

            if (is_numeric($value)) {
                return (int)$value;
            }

            $this->warning('请输入数字');
        }
    }

    public function confirm($question)
    {
        while (true) {

            $answer = strtolower(
                $this->ask($question . ' [y/N]')
            );

            if ($answer === 'y' || $answer === 'yes') {
                return true;
            }

            if (
                $answer === ''
                || $answer === 'n'
                || $answer === 'no'
            ) {
                return false;
            }

            $this->warning('请输入 y 或 n');
        }
    }

    public function select($question, array $options)
    {
        echo PHP_EOL;
        echo $question . PHP_EOL;

        foreach ($options as $index => $option) {
            echo ($index + 1) . ') ' . $option . PHP_EOL;
        }

        while (true) {

            $choice = $this->ask('请选择');

            if (
                is_numeric($choice)
                && isset($options[$choice - 1])
            ) {
                return $options[$choice - 1];
            }

            $this->warning('选择无效');
        }
    }

    public function askFile($question)
    {
        while (true) {

            $file = $this->ask($question);

            if (!file_exists($file)) {
                $this->warning('文件不存在');
                continue;
            }

            if (!is_readable($file)) {
                $this->warning('文件不可读');
                continue;
            }

            return $file;
        }
    }

    public function pause($message = 'Press Enter to continue...')
    {
        $this->ask($message);
    }

    public function table(array $headers, array $rows)
    {
        $widths = array();

        foreach ($headers as $index => $header) {
            $widths[$index] = strlen($header);
        }

        foreach ($rows as $row) {

            foreach ($row as $index => $value) {

                $len = strlen((string)$value);

                if ($len > $widths[$index]) {
                    $widths[$index] = $len;
                }
            }
        }

        $this->printTableLine($widths);
        $this->printTableRow($headers, $widths);
        $this->printTableLine($widths);

        foreach ($rows as $row) {
            $this->printTableRow($row, $widths);
        }

        $this->printTableLine($widths);
    }

    public function progressStart($total)
    {
        $this->progressTotal = max(1, (int)$total);
        $this->progressCurrent = 0;

        $this->renderProgress();
    }

    public function progressAdvance($step = 1)
    {
        $this->progressCurrent += $step;

        if ($this->progressCurrent > $this->progressTotal) {
            $this->progressCurrent = $this->progressTotal;
        }

        $this->renderProgress();
    }

    public function progressFinish()
    {
        $this->progressCurrent = $this->progressTotal;

        $this->renderProgress();

        echo PHP_EOL;
    }

    protected function renderProgress()
    {
        $percent = floor(
            ($this->progressCurrent / $this->progressTotal) * 100
        );

        $barLength = 30;

        $filled = floor(
            ($percent / 100) * $barLength
        );

        $bar =
            str_repeat('#', $filled) .
            str_repeat('-', $barLength - $filled);

        echo "\r[{$bar}] {$percent}% ({$this->progressCurrent}/{$this->progressTotal})";
    }

    protected function colorPrint($message, $colorCode)
    {
        echo "\033[" . $colorCode . "m";
        echo $message;
        echo "\033[0m";
        echo PHP_EOL;
    }

    protected function printTableLine(array $widths)
    {
        echo '+';

        foreach ($widths as $width) {
            echo str_repeat('-', $width + 2) . '+';
        }

        echo PHP_EOL;
    }

    protected function printTableRow(array $row, array $widths)
    {
        echo '|';

        foreach ($row as $index => $value) {

            echo ' ';
            echo str_pad(
                (string)$value,
                $widths[$index],
                ' '
            );
            echo ' |';
        }

        echo PHP_EOL;
    }
}
