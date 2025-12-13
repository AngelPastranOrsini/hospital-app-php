<?php
// class/class.DataExceptions.php
class DataException extends Exception {}
class InvalidDniException extends DataException {}
class InvalidFieldException extends DataException {}
class NotFoundException extends DataException {}
