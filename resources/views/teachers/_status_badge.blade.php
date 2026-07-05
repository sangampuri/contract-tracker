{{-- Reusable status badge. Pass $status variable. --}}
@if($status === 'active')
    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-medium">Active</span>
@elseif($status === 'expiring_soon')
    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-sm font-medium">Expiring Soon</span>
@elseif($status === 'expired')
    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm font-medium">Expired</span>
@else
    <span class="text-gray-400 text-sm">—</span>
@endif