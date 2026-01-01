<?php
error_reporting(E_ALL);

$commandKeys = [
  'exit' => 'exit is a shell builtin',
  'echo' => 'echo is a shell builtin',
  'type' => 'type is a shell builtin',
];

while (true) {
  fwrite(STDOUT, "$ ");

  $command = rtrim(fgets(STDIN), "\r\n");

  if ($command === '') {
    continue;
  }

  $spacePosition = strpos($command, ' ');

  if ($spacePosition === false) {
    $commandKey = $command;
    $commandValue = '';
  } else {
    $commandKey = substr($command, 0, $spacePosition);
    $commandValue = substr($command, $spacePosition + 1);
  }

  if (array_key_exists($commandKey, $commandKeys) === false) {
    fwrite(STDOUT, $command . ": command not found\n");
    continue;
  }

  if ($commandKey === 'exit') {
    break;
  }

  if ($commandKey === 'echo') {
    fwrite(STDOUT, $commandValue . "\n");
    continue;
  }

  if ($commandKey === 'type') {
    if (array_key_exists($commandValue, $commandKeys)) {
      fwrite(STDOUT, $commandKeys[$commandValue] . "\n");
      continue;
    } else {
      fwrite(STDOUT, "$commandValue: not found\n");
      continue;
    }
  }
}
