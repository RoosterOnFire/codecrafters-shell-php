<?php
error_reporting(E_ALL);

while (true) {
  fwrite(STDOUT, "$ ");

  $command = rtrim(fgets(STDIN), "\r\n");

  if ($command === '') {
    continue;
  } else if ($command === 'exit') {
    break;
  } else {
    fwrite(STDOUT, $command . ": command not found\n");
  }
}
