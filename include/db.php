<?php 
class Database {
    private static $dbName = 'agestion';
    private static $dbHost = 'localhost';
    private static $dbUsername = 'root';
    private static $dbUserPassword = '';
    private static $cont = null;
  
    public static function connect() {
        if (null == self::$cont) { 
            try { 
                // Try to get database URL from Heroku config vars
                if (getenv('CLEARDB_DATABASE_URL')) {
                    $url = parse_url(getenv('CLEARDB_DATABASE_URL'));
                    $dbhost = $url['host'];
                    $dbuser = $url['user'];
                    $dbpass = $url['pass'];
                    $dbname = substr($url['path'], 1);
                    
                    self::$cont = new PDO(
                        "mysql:host=$dbhost;dbname=$dbname", 
                        $dbuser, 
                        $dbpass
                    );
                } else {
                    // Fallback to local configuration
                    self::$cont = new PDO(
                        "mysql:host=".self::$dbHost.";"."dbname=".self::$dbName, 
                        self::$dbUsername, 
                        self::$dbUserPassword
                    );
                }
                self::$cont->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch(PDOException $e) { 
                die("Connection failed: " . $e->getMessage()); 
            }
       }
       return self::$cont;
    }
     
    public static function disconnect() {
        self::$cont = null;
    }
}
?>