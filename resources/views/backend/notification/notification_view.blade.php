@extends('backend.admin_master')
@section('admin')



<div class="container py-4">
    <div class="bg-white rounded-xl shadow p-4">

        <h4 class="text-xl font-bold mb-4 flex items-center gap-2">
            🔔 Notifications
        </h4>

        @forelse($notifications as $notification)
                @php
                    $actorImage = $notification->data['actor_image'] ?? null;
                @endphp   

            <div class="flex gap-4 p-3 mb-3 rounded-lg border 
                        {{ $notification->read_at ? 'bg-gray-50' : 'bg-blue-50 border-blue-200' }}">

                <div class="flex-shrink-0 mb-1">
                    @if($actorImage === 'Its_order')
                        <img style="height:40px; width:40px;"src="{{ asset('upload/delivered_10543159 (1).png') }}" class="img-fluid rounded-circle" alt="" />                                   
                    
                    @else         
                          <img style="height:40px; width:40px;"src="{{ !empty($notification->data['actor_image'])
                            ? asset('upload/user_images/' . $notification->data['actor_image'])
                            : asset('upload/man.png') }}" class="img-fluid rounded-circle" alt="" />       

                    @endif                        
                </div>

                <div class="flex-1">
                    <p class="font-semibold text-gray-800 mb-1">
                        Order #{{ $notification->data['order_number'] ?? '' }}
                    </p>

                    <p class="text-sm text-gray-600 mb-1">
                        {{ $notification->data['message'] }}
                    </p>

                    <p class="text-xs text-gray-400">
                        {{ $notification->created_at->diffForHumans() }}
                    </p>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-gray-500">
                🎉 No notifications yet
            </div>
        @endforelse

    </div>
</div>






@endsection
