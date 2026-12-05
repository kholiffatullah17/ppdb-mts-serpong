<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="author" content="MTs Serpong">
<meta name="robots" content="{{ $robots ?? 'index,follow,max-image-preview:large' }}">
<link rel="canonical" href="{{ $canonical }}">

<meta property="og:locale" content="id_ID">
<meta property="og:type" content="{{ $type ?? 'website' }}">
<meta property="og:site_name" content="MTs Serpong">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:alt" content="{{ $title }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
