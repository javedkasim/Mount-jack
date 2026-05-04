// Product database — T-shirts for Men, Women, Kids
const PRODUCTS = [
    // ===== MEN =====
    {
        id: 1, category: "men", title: "Classic White Crew Tee",
        description: "Soft 100% organic cotton crew-neck tee with a relaxed fit. Perfect everyday essential.",
        price: 500, rating: 4.5, reviews: 128, tag: "Best Seller",
        images: [
            "https://images.unsplash.com/photo-1666358777087-3d3ebe88cd5e?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE5fHx8ZW58MHx8fHx8",
            "https://images.unsplash.com/photo-1666358777336-df0ec48f5db1?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDE4fHx8ZW58MHx8fHx8",
            "https://images.unsplash.com/photo-1666358777085-099cb64f2136?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDIxfHx8ZW58MHx8fHx8",
        ],
        colors: ["#ffffff", "#1a1a1a", "#3b5998", "#808080"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },
    {
        id: 2, category: "men", title: "Vintage Graphic Tee",
        description: "Retro-inspired graphic print on heavyweight cotton. A statement piece for casual wear.",
        price: 650, rating: 4.7, reviews: 89, tag: "New",
        images: [
            "https://plus.unsplash.com/premium_photo-1690820318599-5920fdf6330e?w=300&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1pbi1zYW1lLXNlcmllc3w0fHx8ZW58MHx8fHx8",
            "https://plus.unsplash.com/premium_photo-1690820317533-8baf7dbf7ffc?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1pbi1zYW1lLXNlcmllc3w2fHx8ZW58MHx8fHx8",
            "https://plus.unsplash.com/premium_photo-1690820317496-da1a320949d0?w=300&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1pbi1zYW1lLXNlcmllc3w4fHx8ZW58MHx8fHx8"
        ],
        colors: ["#1a1a1a", "#8b4513", "#556b2f"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },
    {
        id: 3, category: "men", title: "Striped Polo Shirt",
        description: "Smart-casual striped polo with mother-of-pearl buttons. Pique cotton blend.",
        price: 900, rating: 4.3, reviews: 56, tag: "Sale",
        images: [
            "https://images.unsplash.com/photo-1666358083648-68aff30bfbbc?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1666358085605-b3b717d5a210?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDF8fHxlbnwwfHx8fHw%3D",
            "https://images.unsplash.com/photo-1666358085449-a10a39f33942?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDIzfHx8ZW58MHx8fHx8"
        ],
        colors: ["#000080", "#8b0000", "#ffffff"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },
    {
        id: 4, category: "men", title: "Athletic Performance Tee",
        description: "Moisture-wicking quick-dry fabric. Ideal for workouts and active lifestyles.",
        price: 560, rating: 4.6, reviews: 203, tag: "Hot",
        images: [
            "https://images.unsplash.com/photo-1630952588093-44767c9403a4?q=80&w=764&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1630952588138-941bc6baf18c?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDF8fHxlbnwwfHx8fHw%3D",
            "https://images.unsplash.com/photo-1630952588154-63430b0f4d60?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDJ8fHxlbnwwfHx8fHw%3D"
        ],
        colors: ["#1a1a1a", "#ff0000", "#0000ff", "#ffffff"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },
    {
        id: 5, category: "men", title: "Henley Long Sleeve",
        description: "Three-button henley in slub cotton. Versatile layering piece for cooler days.",
        price: 780, rating: 4.4, reviews: 67,
        images: [
            "https://images.unsplash.com/photo-1636533104731-1613d7deaaa3?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1636452148234-1d46c4b85b8c?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDF8fHxlbnwwfHx8fHw%3D",
            "https://images.unsplash.com/photo-1636593046648-aa568222c55b?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDJ8fHxlbnwwfHx8fHw%3D"
        ],
        colors: ["#5d4037", "#37474f", "#000000"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },
    {
        id: 6, category: "men", title: "Pocket Tee Essential",
        description: "Minimalist tee with chest pocket detail. Soft-washed for that lived-in feel.",
        price: 400, rating: 4.2, reviews: 145, tag: "Sale",
        images: [
            "https://images.unsplash.com/photo-1648249538529-2a24d088ca11?q=80&w=654&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1648249988677-75a62c4f3ea9?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDN8fHxlbnwwfHx8fHw%3D",
            "https://images.unsplash.com/photo-1648249590658-ad7761bb9329?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDV8fHxlbnwwfHx8fHw%3D"
        ],
        colors: ["#ffffff", "#000000", "#808080", "#f5deb3"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },

    // ===== WOMEN =====
    {
        id: 7, category: "women", title: "Boyfriend Fit Tee",
        description: "Relaxed boyfriend cut in ultra-soft cotton. Effortlessly chic and comfortable.",
        price: 530, rating: 4.8, reviews: 312, tag: "Best Seller",
        images: [
            "https://plus.unsplash.com/premium_photo-1690349404224-53f94f20df8f?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://plus.unsplash.com/premium_photo-1690349404248-3ddd9be40eb1?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDJ8fHxlbnwwfHx8fHw%3D",
            "https://plus.unsplash.com/premium_photo-1690034978793-5504aba3a401?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDh8fHxlbnwwfHx8fHw%3D",
        ],
        colors: ["#ffc0cb", "#ffffff", "#000000", "#dda0dd"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },
    {
        id: 8, category: "women", title: "Cropped Ribbed Tee",
        description: "Body-hugging ribbed knit with cropped hem. Perfect with high-waisted bottoms.",
        price: 460, rating: 4.6, reviews: 178, tag: "Hot",
        images: [
            "https://images.unsplash.com/photo-1591838535785-9603d677507f?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1591838497997-e0f38428c5c5?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDF8fHxlbnwwfHx8fHw%3D",
            "https://images.unsplash.com/photo-1638893427709-28865ba8f183?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDJ8fHxlbnwwfHx8fHw%3D"
        ],
        colors: ["#000000", "#ffffff", "#8b4513", "#ff69b4"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },
    {
        id: 9, category: "women", title: "Floral Print Tee",
        description: "Delicate floral pattern on lightweight cotton voile. Romantic and feminine.",
        price: 680, rating: 4.5, reviews: 92, tag: "New",
        images: [
            "https://images.unsplash.com/photo-1661110546797-d86cc72a2765?q=80&w=880&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1661110546824-b57442cad3a5?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDF8fHxlbnwwfHx8fHw%3D",
            "https://images.unsplash.com/photo-1661110546798-74f41273fbc7?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDV8fHxlbnwwfHx8fHw%3D"
        ],
        colors: ["#ffe4e1", "#e6e6fa", "#fffacd"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },
    {
        id: 10, category: "women", title: "V-Neck Slim Tee",
        description: "Flattering v-neckline in stretchy modal blend. Wardrobe staple in every color.",
        price: 440, rating: 4.4, reviews: 256,
        images: [
            "https://images.unsplash.com/photo-1550604515-6481209d1a86?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1551799517-b10420dd6c7e?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDF8fHxlbnwwfHx8fHw%3D",
            "https://images.unsplash.com/photo-1550505365-a6b201c374b8?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDV8fHxlbnwwfHx8fHw%3D"
        ],
        colors: ["#ffffff", "#000000", "#dc143c", "#191970", "#228b22"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },
    {
        id: 11, category: "women", title: "Off-Shoulder Top",
        description: "Trendy off-shoulder design with elastic neckline. Beach-to-bar versatility.",
        price: 600, rating: 4.3, reviews: 134, tag: "Sale",
        images: [
            "https://images.unsplash.com/photo-1583744999783-efe9dc5eac91?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1583744946564-b52ac1c389c8?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDF8fHxlbnwwfHx8fHw%3D",
        ],
        colors: ["#ffffff", "#ffb6c1", "#000000"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },
    {
        id: 12, category: "women", title: "Oversized Statement Tee",
        description: "Drop-shoulder oversized fit with bold typography print. Streetwear vibes.",
        price: 730, rating: 4.7, reviews: 88, tag: "New",
        images: [
            "https://plus.unsplash.com/premium_photo-1691367279675-0e466cfb5135?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://plus.unsplash.com/premium_photo-1691367279053-ffa6edf80181?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDV8fHxlbnwwfHx8fHw%3D",
            "https://plus.unsplash.com/premium_photo-1691367279293-f82232361dae?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDJ8fHxlbnwwfHx8fHw%3D"
        ],
        colors: ["#000000", "#ffffff", "#ff6347"],
        sizes: ["S", "M", "XL", "XXL", "3XL", "4XL", "5XL"]
    },

    // ===== KIDS =====
    {
        id: 13, category: "kid", title: "Dinosaur Print Tee",
        description: "Fun dinosaur graphics on super-soft cotton. Kids love the bright colors!",
        price: 375, rating: 4.9, reviews: 421, tag: "Best Seller",
        images: [
            "https://plus.unsplash.com/premium_photo-1693242804074-20a78966f4e6?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://plus.unsplash.com/premium_photo-1693242804125-e58602d5e54d?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDJ8fHxlbnwwfHx8fHw%3D",
            "https://plus.unsplash.com/premium_photo-1693242804122-d55db921f0f4?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDN8fHxlbnwwfHx8fHw%3D"
        ],
        colors: ["#32cd32", "#ff8c00", "#1e90ff"],
        sizes: ["2T", "3T", "4T", "5T", "6", "7", "8"]
    },
    {
        id: 14, category: "kid", title: "Rainbow Stripe Tee",
        description: "Cheerful rainbow stripes with snap shoulder for easy dressing. Toddler favorite.",
        price: 330, rating: 4.7, reviews: 187, tag: "Hot",
        images: [
            "https://images.unsplash.com/photo-1605387970597-14099082c5db?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1605387889144-d11688cd5e13?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDJ8fHxlbnwwfHx8fHw%3D",
        ],
        colors: ["#ffffff", "#ffe4e1"],
        sizes: ["2T", "3T", "4T", "5T", "6"]
    },
    {
        id: 15, category: "kid", title: "Superhero Logo Tee",
        description: "Officially licensed superhero design. Made from gentle, hypoallergenic cotton.",
        price: 380, rating: 4.8, reviews: 256, tag: "New",
        images: [
            "https://images.unsplash.com/photo-1750508720320-efd342adf07f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTI2fHxraWRzJTIwdCUyMHNoaXJ0fGVufDB8fDB8fHww",
            "https://images.unsplash.com/photo-1750508719905-c843b82dde8c?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTM3fHxraWRzJTIwdCUyMHNoaXJ0fGVufDB8fDB8fHww",
        ],
        colors: ["#ff0000", "#0000ff", "#000000"],
        sizes: ["4", "5", "6", "7", "8", "10", "12"]
    },
    // {
    //     id: 16, category: "kid", title: "Animal Friends Tee",
    //     description: "Cute animal illustrations on breathable organic cotton. Eco-friendly dyes.",
    //     price: 310, rating: 4.6, reviews: 143, tag: "Sale",
    //     images: [
    //         "https://images.unsplash.com/photo-1622290291468-a28f7a7dc6a8?w=600",
    //         "https://images.unsplash.com/photo-1503944583220-79d8926ad5e2?w=600",
    //         "https://images.unsplash.com/photo-1519278409-1f56fdda7fe5?w=600"
    //     ],
    //     colors: ["#ffe4b5", "#b0e0e6", "#ffb6c1"],
    //     sizes: ["2T", "3T", "4T", "5T", "6", "7"]
    // },
    // {
    //     id: 17, category: "kid", title: "Sports Jersey Tee",
    //     description: "Athletic-style number jersey for active kids. Quick-dry performance fabric.",
    //     price: 400, rating: 4.5, reviews: 98,
    //     images: [
    //         "https://images.unsplash.com/photo-1519278409-1f56fdda7fe5?w=600",
    //         "https://images.unsplash.com/photo-1622290291468-a28f7a7dc6a8?w=600",
    //         "https://images.unsplash.com/photo-1503944583220-79d8926ad5e2?w=600"
    //     ],
    //     colors: ["#ff0000", "#0000ff", "#008000", "#ffd700"],
    //     sizes: ["5", "6", "7", "8", "10", "12", "14"]
    // },
    // {
    //     id: 18, category: "kid", title: "Glow-in-Dark Stars Tee",
    //     description: "Magical stars that glow at night! Soft cotton blend with non-toxic glow ink.",
    //     price: 440, rating: 4.9, reviews: 312, tag: "Hot",
    //     images: [
    //         "https://images.unsplash.com/photo-1503944583220-79d8926ad5e2?w=600",
    //         "https://images.unsplash.com/photo-1519278409-1f56fdda7fe5?w=600",
    //         "https://images.unsplash.com/photo-1622290291468-a28f7a7dc6a8?w=600"
    //     ],
    //     colors: ["#191970", "#000000", "#4b0082"],
    //     sizes: ["3T", "4T", "5T", "6", "7", "8", "10"]
    // }
];
