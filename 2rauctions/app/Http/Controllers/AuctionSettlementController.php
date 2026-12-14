<?php

namespace App\Http\Controllers;

class AuctionSettlementController extends Controller
{
    public function wins()
    {
        return redirect()->route('my-auctions.index');
    }

    public function sales()
    {
        return redirect()->route('my-auctions.index');
    }
}