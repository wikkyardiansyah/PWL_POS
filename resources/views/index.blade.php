ajax: {
    url: "{{ url('level/list') }}",
    type: "POST",
    data: function (d) {
        d._token = '{{ csrf_token() }}';
    }
},