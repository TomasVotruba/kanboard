<?php

namespace Kanboard\Event;

class TaskListEvent extends GenericEvent
{
    public function setTasks(array &$tasks): void
    {
        $this->container['tasks'] =& $tasks;
    }
}
