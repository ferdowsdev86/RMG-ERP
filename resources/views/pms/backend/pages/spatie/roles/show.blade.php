<div class="form-group row">
    <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover">
            <tr>
                <th style="width: 33%">
                    Role
                </th>
                <th>
                    Permissions
                </th>
            </tr>

            <tbody>
            <tr>
                <td>
                    <h4><strong>{{$role->name}}</strong></h4>
                    <hr>
                    <p>
                        <strong>Word Restrictions:</strong>
                        {{ implode(', ', array_map(function($value){
                            return ucwords($value);
                        }, isset(json_decode($role->word_restrictions, true)[0]) ? json_decode($role->word_restrictions, true) : [])) }}
                    </p>
                </td>

                <td>

                    @if(!empty($rolePermissions))

                        @foreach($rolePermissions as $v)

                            <label class="label label-success">{{ $v->name }},</label>

                        @endforeach

                    @endif
                </td>

            </tr>
            </tbody>

        </table>
    </div>
</div>