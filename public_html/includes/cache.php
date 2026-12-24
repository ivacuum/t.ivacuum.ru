<?php

class cache_common
{
	var $used = false;

	/**
	* Returns value of variable
	*/
	function get($name)
	{
		return false;
	}

	/**
	* Returns only found variables: name => value
	*/
	function get_many($names)
	{
		return array();
	}

	/**
	* Store value of variable
	*/
	function set($name, $value, $ttl = 0)
	{
		return false;
	}

	/**
	* Remove variable
	*/
	function rm($name)
	{
		return false;
	}

	/**
	* Remove all variables
	*/
	function clean()
	{
		return false;
	}
}

class cache_memcached extends cache_common
{
	var $used = true;

	var $cfg;
	var $memcache;
	var $prefix = '';

	function __construct($cfg)
	{
		if( !$this->is_installed() )
		{
			die('Error: Memcached extension not installed');
		}

		if( $cfg['prefix'] )
		{
			$this->prefix = $cfg['prefix'] . '_';
		}

		$this->cfg = $cfg;
		$this->memcache = new Memcached('tracker');
        $this->memcache->addServer($this->cfg['host'], $this->cfg['port']);
	}

	function get($name)
	{
		return $this->memcache->get($this->prefix . $name);
	}

	function set($name, $value, $ttl = 2592000)
	{
		if( !$this->memcache->replace($this->prefix . $name, $value, $ttl) )
		{
			return $this->memcache->set($this->prefix . $name, $value, $ttl);
		}

		return true;
	}

	function rm($name)
	{
		return $this->memcache->delete($this->prefix . $name, 0);
	}

	function is_installed()
	{
		return class_exists('Memcached');
	}
}

class cache_redis extends cache_common
{
	var $used = true;

	var $redis;
	var $prefix;

	function __construct($cfg)
	{
		$this->redis = redis_client();
		$this->prefix = $cfg['prefix'] . '_cache_';
	}

	function get($name)
	{
		$value = $this->redis->get($this->prefix . $name);

		return ($value !== null) ? unserialize($value, array('allowed_classes' => false)) : false;
	}

	function get_many($names)
	{
		$values = array();
		$keys = array_map(fn($name) => $this->prefix . $name, $names);

		foreach( $this->redis->mget($keys) as $i => $value )
		{
			if( $value !== null )
			{
				$values[$names[$i]] = unserialize($value, array('allowed_classes' => false));
			}
		}

		return $values;
	}

	function set($name, $value, $ttl = 2592000)
	{
		return $this->redis->setex($this->prefix . $name, $ttl, serialize($value));
	}

	function rm($name)
	{
		return $this->redis->del($this->prefix . $name);
	}

	/**
	* Redis общий с другими сайтами, поэтому удаляются только ключи со своим префиксом
	*/
	function clean()
	{
		$keys = iterator_to_array(new \Predis\Collection\Iterator\Keyspace($this->redis, $this->prefix . '*', 1000), false);

		foreach( array_chunk($keys, 1000) as $chunk )
		{
			$this->redis->del($chunk);
		}
	}
}

/**
* Одно подключение на запрос для кэша и datastore
*/
function redis_client()
{
	static $redis;

	return $redis ??= new \Predis\Client($GLOBALS['bb_cfg']['redis']);
}
