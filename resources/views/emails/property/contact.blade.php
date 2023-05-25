<x-mail::message>
# New contact request


A new request has been made for the property. <a href="{{ route('property.show', ['slug' => $property->getSlug(), 'property' => $property]) }}"> {{ $property->title }} </a>.


- Firstname : {{ $data['firstname'] }}
- Lastname : {{ $data['lastname'] }}
- Phone : {{ $data['phone'] }}
- Email : {{ $data['email'] }}


**Message : **<br>
    {{$data['message']}}


</x-mail::message>
