
@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="text-2xl font-bold">Website Settings</h2>
        <p class="text-gray-500">Manage your website information.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- GENERAL SETTINGS -->
        <div class="bg-white p-6 rounded-lg shadow mb-5">

            <h3 class="text-xl font-semibold mb-4">
                General Settings
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2">Website Name</label>
                    <input type="text" name="site_name"
                        value="{{ old('site_name', $setting->site_name) }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-2">Tagline</label>
                    <input type="text" name="tagline"
                        value="{{ old('tagline', $setting->tagline) }}"
                        class="w-full border rounded p-2">
                </div>

                <div class="md:col-span-2">
                    <label class="block mb-2">Website Description</label>
                    <textarea name="site_description"
                        class="w-full border rounded p-2"
                        rows="3">{{ old('site_description', $setting->site_description) }}</textarea>
                </div>

                <div>
                    <label class="block mb-2">Website Logo</label>
                    <input type="file" name="logo"
                        accept="image/png,image/jpeg,image/webp,image/svg+xml"
                        class="w-full border rounded p-2">

                    @if($setting->logo)
                        <img src="{{ asset('storage/'.$setting->logo) }}"
                             class="mt-3 h-16 object-contain">
                    @endif
                </div>

                <div>
                    <label class="block mb-2">Favicon</label>
                    <input type="file" name="favicon"
                        accept="image/png,image/jpeg,image/x-icon,image/webp"
                        class="w-full border rounded p-2">

                    @if($setting->favicon)
                        <img src="{{ asset('storage/'.$setting->favicon) }}"
                             class="mt-3 h-10 w-10 object-contain">
                    @endif
                </div>

            </div>
        </div>

        <!-- CONTACT SETTINGS -->
        <div class="bg-white p-6 rounded-lg shadow mb-5">

            <h3 class="text-xl font-semibold mb-4">
                Contact Settings
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                @foreach([
                    'phone' => 'Phone Number',
                    'alternate_phone' => 'Alternate Phone',
                    'email' => 'Email Address',
                    'alternate_email' => 'Alternate Email'
                ] as $name => $label)

                    <div>
                        <label class="block mb-2">{{ $label }}</label>

                        <input type="{{ str_contains($name, 'email') ? 'email' : 'text' }}"
                            name="{{ $name }}"
                            value="{{ old($name, $setting->$name) }}"
                            class="w-full border rounded p-2">
                    </div>

                @endforeach

                <div class="md:col-span-2">
                    <label class="block mb-2">Office Address</label>

                    <textarea name="address"
                        class="w-full border rounded p-2"
                        rows="3">{{ old('address', $setting->address) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block mb-2">Google Maps URL</label>

                    <input type="url" name="map_url"
                        value="{{ old('map_url', $setting->map_url) }}"
                        class="w-full border rounded p-2">
                </div>

            </div>
        </div>

        <!-- SOCIAL MEDIA SETTINGS -->
        <div class="bg-white p-6 rounded-lg shadow mb-5">

            <h3 class="text-xl font-semibold mb-4">
                Social Media Settings
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                @foreach([
                    'facebook' => 'Facebook URL',
                    'instagram' => 'Instagram URL',
                    'linkedin' => 'LinkedIn URL',
                    'youtube' => 'YouTube URL',
                    'twitter' => 'Twitter / X URL'
                ] as $name => $label)

                    <div>
                        <label class="block mb-2">{{ $label }}</label>

                        <input type="url" name="{{ $name }}"
                            value="{{ old($name, $setting->$name) }}"
                            class="w-full border rounded p-2">
                    </div>

                @endforeach

            </div>
        </div>

        <!-- SEO SETTINGS -->
        <div class="bg-white p-6 rounded-lg shadow mb-5">

            <h3 class="text-xl font-semibold mb-4">
                SEO Settings
            </h3>

            <div class="space-y-4">

                <div>
                    <label class="block mb-2">Meta Title</label>

                    <input type="text" name="meta_title"
                        value="{{ old('meta_title', $setting->meta_title) }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-2">Meta Description</label>

                    <textarea name="meta_description"
                        class="w-full border rounded p-2"
                        rows="3">{{ old('meta_description', $setting->meta_description) }}</textarea>
                </div>

                <div>
                    <label class="block mb-2">Meta Keywords</label>

                    <textarea name="meta_keywords"
                        class="w-full border rounded p-2"
                        rows="2">{{ old('meta_keywords', $setting->meta_keywords) }}</textarea>
                </div>

            </div>
        </div>

        <!-- SMTP SETTINGS -->
        <div class="bg-white p-6 rounded-lg shadow mb-5">

            <h3 class="text-xl font-semibold mb-4">
                Email / SMTP Settings
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2">SMTP Host</label>
                    <input type="text" name="smtp_host"
                        value="{{ old('smtp_host', $setting->smtp_host) }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-2">SMTP Port</label>
                    <input type="number" name="smtp_port"
                        value="{{ old('smtp_port', $setting->smtp_port) }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-2">Encryption</label>

                    <select name="smtp_encryption"
                        class="w-full border rounded p-2">

                        <option value="">None</option>

                        <option value="tls"
                            @selected(old('smtp_encryption', $setting->smtp_encryption) == 'tls')>
                            TLS
                        </option>

                        <option value="ssl"
                            @selected(old('smtp_encryption', $setting->smtp_encryption) == 'ssl')>
                            SSL
                        </option>

                    </select>
                </div>

                <div>
                    <label class="block mb-2">SMTP Username</label>
                    <input type="text" name="smtp_username"
                        value="{{ old('smtp_username', $setting->smtp_username) }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-2">SMTP Password</label>
                    <input type="password" name="smtp_password"
                        autocomplete="new-password"
                        placeholder="Leave blank to keep existing password"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-2">Sender Name</label>
                    <input type="text" name="mail_from_name"
                        value="{{ old('mail_from_name', $setting->mail_from_name) }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-2">Sender Email</label>
                    <input type="email" name="mail_from_address"
                        value="{{ old('mail_from_address', $setting->mail_from_address) }}"
                        class="w-full border rounded p-2">
                </div>

            </div>
        </div>

        <!-- ANALYTICS SETTINGS -->
        <div class="bg-white p-6 rounded-lg shadow mb-5">

            <h3 class="text-xl font-semibold mb-4">
                Analytics Settings
            </h3>

            <div class="space-y-4">

                <div>
                    <label class="block mb-2">Google Analytics ID</label>

                    <input type="text" name="google_analytics_id"
                        value="{{ old('google_analytics_id', $setting->google_analytics_id) }}"
                        placeholder="G-XXXXXXXXXX"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-2">Google Tag Manager ID</label>

                    <input type="text" name="google_tag_manager_id"
                        value="{{ old('google_tag_manager_id', $setting->google_tag_manager_id) }}"
                        placeholder="GTM-XXXXXXX"
                        class="w-full border rounded p-2">
                </div>

            </div>
        </div>

        <!-- SAVE BUTTON -->
        <div class="mb-5">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                Save All Settings
            </button>
        </div>

    </form>

</div>

@endsection
