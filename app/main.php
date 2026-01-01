<?php
error_reporting(E_ALL);

$commandKeys = [
  'exit' => 'exit is a shell builtin',
  'echo' => 'echo is a shell builtin',
  'type' => 'type is a shell builtin',
];

$PATH = getenv('PATH');

if (is_array($PATH)) {
  // do nothing
} elseif (is_string($PATH)) {
  $PATH = explode(':', $PATH);
} else {
  throw new \Exception('PATH is not a string or array');
}

$quit = false;

while ($quit === false) {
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
      fwrite(STDOUT, "$commandKeys[$commandValue]\n");
      continue;
    }

    $foundCommand = false;

    foreach ($PATH as $path) {
      $filePath = "$path/$commandValue";
      $fileExecutable = is_executable($filePath);
      $foundCommand = $fileExecutable;

      if ($fileExecutable === false) {
        continue;
      }

      fwrite(STDOUT, "$commandValue is $filePath\n");

      break;
    }

    if ($foundCommand === false) {
      fwrite(STDOUT, "$commandValue: not found\n");
    }
  }
}
