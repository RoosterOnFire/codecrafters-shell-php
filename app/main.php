<?php
error_reporting(E_ALL);

while (true) {
  fwrite(STDOUT, "$ ");

  $command = rtrim(fgets(STDIN), "\r\n");

  if ($command === '') {
    continue;
  }

  if (str_starts_with($command, 'exit')) {
    break;
  }

  if (str_starts_with($command, 'echo ')) {
    $echo = substr($command, 5);
    fwrite(STDOUT, $echo . "\n");
    continue;
  }

  fwrite(STDOUT, $command . ": command not found\n");
}
