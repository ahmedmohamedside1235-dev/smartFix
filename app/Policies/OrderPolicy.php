<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Fixer;
use App\Models\Order;

class OrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Fixer $fixer): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Fixer $fixer, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Fixer $fixer): bool
    {
        return false;
    }

    /**
     * Determine whether the Fixer can reviewing the model.
     */
    public function authorizedOrderFixer(Fixer $fixer, Order $order): bool
    {
        return  $order->fixer_id === $fixer->id;
    }

    public function authorizedOrderClient(Client $client, Order $order): bool
    {
        return  $order->client_id === $client->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Fixer $fixer, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Fixer $fixer, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Fixer $fixer, Order $order): bool
    {
        return false;
    }
}
