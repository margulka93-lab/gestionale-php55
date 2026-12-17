<?php
class Collezione implements ArrayAccess, IteratorAggregate, Countable, Serializable
{
    private $elementi = array();

    public function offsetExists($k) { return isset($this->elementi[$k]); }
    public function offsetGet($k)    { return isset($this->elementi[$k]) ? $this->elementi[$k] : null; }
    public function offsetSet($k, $v) {
        if ($k === null) {
            $this->elementi[] = $v;
        } else {
            $this->elementi[$k] = $v;
        }
    }
    public function offsetUnset($k)  { unset($this->elementi[$k]); }
    public function getIterator()    { return new ArrayIterator($this->elementi); }
    public function count()          { return count($this->elementi); }
    public function serialize()      { return serialize($this->elementi); }
    public function unserialize($s)  { $this->elementi = unserialize($s); }
}
