<ul class="nav nav-tabs"  role="tablist">
	@foreach($permissions as $key => $module)
  	<li class="nav-item">
     	<a class="nav-link @if($key == 'HR') active @endif" id="{{$key}}-tab" data-toggle="tab" href="#{{$key}}" role="tab" aria-controls="{{$key}}" aria-selected="true">{{$key}}</a>
  	</li>
  	@endforeach
</ul>
<div class="tab-content" >
    @foreach($allPermissions as $key => $module)
    <div class="tab-pane fade @if($key == 'HR') active show @endif" id="{{ $key }}" role="tabpanel" aria-labelledby="{{ $key }}-tab">
        <div id="accordion-{{ $key }}">
            @php $count = 0; @endphp
            @foreach($module as $groupName => $groupPermissions)
                @php $count++; @endphp
                <div class="card">
                    <div class="card-header">
                        <input type="checkbox" id="Sl-{{ $key }}-{{ $count }}" style="transform: scale(1.5);"> &nbsp;
                        <a class="permission-item @if($count != 1) collapsed @endif" data-toggle="collapse" href="#{{ $key }}-{{ $count }}">
                            {{ $groupName }} <i class="fa fa-angle-double-right f-16"></i>
                        </a>
                    </div>
                    <div id="{{ $key }}-{{ $count }}" class="collapse @if($count == 1) show @endif" data-parent="#accordion-{{ $key }}">
                        <div class="card-body">
                            <div class="row permissions_{{ $groupName }}">
                                @foreach($groupPermissions as $permission)
                                    @php
                                        $permName = $permission->name;
                                        $hasPerm = in_array($permName, $userPermissions);
                                        $isDirect = in_array($permName, $directPermissions);
                                    @endphp
                                    <div class="col-sm-4">
                                        <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline @if($isDirect) direct @endif">
                                            <input type="checkbox"
                                                   class="permissions custom-control-input bg-success"
                                                   id="perm-{{ $permission->id }}"
                                                   value="{{ $permName }}"
                                                   name="permissions[]"
                                                   @if($hasPerm) checked @endif
                                                   @if($hasPerm && !$isDirect)
                                                       disabled="disabled"
                                                       rel='tooltip'
                                                       data-tooltip-location='top'
                                                       data-tooltip='This permission cannot be revoked here. Please change it in the Roles page'
                                                   @endif
                                            >
                                            <label class="custom-control-label" for="perm-{{ $permission->id }}">{{ $permName }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
	@endforeach
</div>