<?php
$timezone = $timezone instanceof static ? $timezone : new static($timezone->getName());
$valid = $object instanceof static && $object->isValid();
