@forelse ($tasks as $task)
    <div class="main_category_boxx">
        <span><a href="#"><img src="{{ asset('images/mc1.png') }}" alt="" /></a></span>

        <div class="informationn">
            <a href="#">{{ $task->title }}</a>
            <div class="cat_subcat_sec">
                <span><img src="{{ asset('images/tags.png') }}" alt=""> Priority:
                    {{ ucfirst($task->priority) }}</span>
                <span><img src="{{ asset('images/locationn.png') }}" alt=""> Assigned To:
                    {{ $task->assignedTo->name ?? 'Unassigned' }}</span>
                <span><img src="{{ asset('images/user.png') }}" alt=""> Assigned By:
                    {{ $task->creator->name ?? 'N/A' }}</span>
            </div>
            <p>{{ Str::limit($task->description, 150) }}</p>

            <!-- AJAX Comment Box -->
            <div class="mt-4">
                <textarea class="form-control comment-input" data-task-id="{{ $task->id }}" rows="2"
                    placeholder="Write a comment..."></textarea>
                <button class="submit-comment mt-1 btn btn-sm btn-success" data-task-id="{{ $task->id }}">Post</button>
                <div class="task-comments mt-2" id="comments-{{ $task->id }}">
                    @foreach ($task->comments as $comment)
                        <div class="border p-1 mb-1">
                            <strong>{{ $comment->user->name }}:</strong> {{ $comment->comment }}
                            <br>
                            <small class="text-muted" style="font-size: 12px;">
                                {{ $comment->created_at->format('g:i A, l') }}
                            </small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="price_area for_sdasbord_nna">
            <p>Status: <span id="task-status-{{ $task->id }}">{{ ucfirst($task->status) }}</span></p>

            @if(Auth::user()->role == 'employee' && Auth::id() == $task->assigned_to && !in_array($task->status, ['done', 'completed']))
                <a href="javascript:void(0)" class="update-status-link" data-task-id="{{ $task->id }}" data-status="done"
                    title="Mark as Done">
                    <img src="{{ asset('images/icon08.png') }}" alt="Mark Done"> Done
                </a>

                <a href="javascript:void(0)" class="update-status-link" data-task-id="{{ $task->id }}" data-status="rejected"
                    title="Reject Task">
                    <img src="{{ asset('images/remove.png') }}" alt="Reject Task"> Reject
                </a>
            @endif
        </div>


    </div>
@empty
    <p class="text-center">No tasks found.</p>
@endforelse

<!-- Pagination -->
<div class="paginationsec mt-4">
    {{ $tasks->links() }}
</div>