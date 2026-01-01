<?php
error_reporting(E_ALL);

fwrite(STDOUT, "$ ");

$command = rtrim(fgets(STDIN), "\r\n");

fwrite(STDOUT, $command . ": command not found\n");
