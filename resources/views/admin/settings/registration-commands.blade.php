@extends('admin.layouts.admin')

@section('title', trans('admin.settings.registration_commands.title'))

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">{{ trans('admin.settings.registration_commands.title') }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.settings.registration-commands.update') }}" method="POST" v-scope="{ commands: @js(old('commands', $commands)) }">
                @csrf

                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" id="registrationCommandsEnabled" name="enabled" value="1" @checked(old('enabled', $enabled))>
                        <label class="form-check-label" for="registrationCommandsEnabled">{{ trans('admin.settings.registration_commands.enabled') }}</label>
                    </div>
                    <small class="form-text">{{ trans('admin.settings.registration_commands.info') }}</small>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="registrationCommandServer">{{ trans('admin.settings.registration_commands.server') }}</label>
                    <select class="form-select @error('server_id') is-invalid @enderror" id="registrationCommandServer" name="server_id">
                        <option value="">{{ trans('messages.none') }}</option>
                        @foreach($servers as $server)
                            <option value="{{ $server->id }}" @selected((string) old('server_id', $serverId) === (string) $server->id)>
                                {{ $server->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('server_id')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ trans('admin.settings.registration_commands.commands') }}</label>

                    <template v-for="(command, index) in commands" :key="index">
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" :name="'commands[' + index + ']'" v-model="commands[index]" maxlength="500" autocomplete="off">
                            <button type="button" class="btn btn-outline-danger" @click="commands.splice(index, 1)" :aria-label="'{{ trans('admin.settings.registration_commands.remove') }}'">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </template>

                    <button type="button" class="btn btn-outline-secondary" @click="commands.push('')" :disabled="commands.length >= 20">
                        <i class="bi bi-plus-lg"></i> {{ trans('admin.settings.registration_commands.add') }}
                    </button>

                    @error('commands')
                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                    @foreach($errors->get('commands.*') as $commandErrors)
                        @foreach($commandErrors as $error)
                            <span class="invalid-feedback d-block" role="alert"><strong>{{ $error }}</strong></span>
                        @endforeach
                    @endforeach

                    <small class="form-text d-block mt-2">{!! trans('admin.settings.registration_commands.placeholders') !!}</small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> {{ trans('messages.actions.save') }}
                </button>
            </form>
        </div>
    </div>
@endsection
