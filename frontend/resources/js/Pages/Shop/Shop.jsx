import React, { useState, useEffect } from 'react';
import { toast } from 'sonner';

// Components
import ShopHeader from './ShopHeader';
import SearchFilters from './SearchFilters';
import ProductsTable from './ProductsTable';
import ProductModal from './ProductModal';

// Default API data
const defaultApiData = {
    products: [],
    productTypes: ["Курс", "Доступ в канал"],
    billTypes: ["Разовая", "Месячная"],
    currencies: [
        { id: 1, name: "INR" },
        { id: 2, name: "USD" },
        { id: 3, name: "EUR" },
        { id: 4, name: "RUB" },
        { id: 5, name: "BTC" }
    ],
    paymentProviders: [
        { id: 1, name: "Робокаса" },
        { id: 2, name: "Юкаса" }
    ],
    channels: [
        {
            id: 1110431,
            botId: 196,
            tgId: "-100261650669",
            name: "PrivateChannelForSubscribe"
        }
    ],
    bots: [
        { id: 196, name: "Trading Bot" }
    ]
};

// Mock products
const mockProducts = [
    {
        id: 1,
        name: 'VIP Доступ к каналу Трейдинг',
        type: 'Доступ в канал',
        botId: 196,
        channelId: 1110431,
        subscriptionType: 'Месячная',
        currencyId: 3, // EUR
        price: 2500,
        active: true,
        paymentProviderId: 1, // Робокаса
        telegramChannelLink: 'PrivateChannelForSubscribe',
        botLink: 'PrivateChannelForSubscribe',
        createdAt: '2023-05-15',
    },
    {
        id: 2,
        name: 'Курс по криптотрейдингу',
        type: 'Курс',
        botId: 196,
        channelId: 1110431,
        subscriptionType: 'Разовая',
        currencyId: 5, // BTC
        price: 99,
        active: true,
        paymentProviderId: 2, // Юкаса
        telegramChannelLink: 'PrivateChannelForSubscribe',
        botLink: 'PrivateChannelForSubscribe',
        createdAt: '2023-04-20',
    }
];

// Shop component
export function Shop({ data, csrfToken }) {
    // Initialize API data with default values or data from props
    const apiData = {...data};
    console.log(apiData)

    // Initialize products with mock data if API data doesn't contain products
    // const initialProducts = apiData.products && apiData.products.length > 0
    //     ? apiData.products
    //     : mockProducts;

    const initialProducts = apiData.products;

    const [products, setProducts] = useState(initialProducts);
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [editingProduct, setEditingProduct] = useState(null);
    const [searchTerm, setSearchTerm] = useState('');
    const [filters, setFilters] = useState({
        type: '',
        active: '',
        channel: '',
    });
    const [showFilters, setShowFilters] = useState(false);

    const handleOpenCreateModal = () => {
        setEditingProduct(null);
        setIsModalOpen(true);
    };

    const handleOpenEditModal = (product) => {
        setEditingProduct(product);
        setIsModalOpen(true);
    };

    const handleCloseModal = () => {
        setIsModalOpen(false);
        setEditingProduct(null);
    };

    const handleDeleteProduct = (id) => {
        setProducts(products.filter(product => product.id !== id));
        toast.success('Продукт удален');
    };

    const handleToggleActive = (id) => {
        setProducts(products.map(product =>
            product.id === id ? { ...product, active: !product.active } : product
        ));
        const product = products.find(p => p.id === id);
        toast.success(`Продукт "${product?.name}" ${product?.active ? 'деактивирован' : 'активирован'}`);
    };

    const handleSubmitProduct = (formData) => {
        if (editingProduct) {
            // Update existing product
            setProducts(products.map(product =>
                product.id === editingProduct.id
                    ? { ...product, ...formData }
                    : product
            ));

            fetch(`/api/v1/shop/${editingProduct.id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    '_token': csrfToken,
                    'name': formData.name,
                    'type': formData.type,
                    'telegramChannelID': formData.channelId,
                    'telegramChannelLink': formData.telegramChannelLink,
                    'botID': parseInt(formData.botId, 10),
                    'active': formData.active,
                    'subscribeType': formData.subscriptionType,
                    'cost': formData.price,
                    'currencyID': parseInt(formData.currencyId, 10),
                    'paymentID': parseInt(formData.paymentProviderId, 10),
                }),
            })
                .then(res => res.json())
                .then(response => {
                    if (response.status === 'ok') toast.success(`Продукт "${formData.name}" обновлен`);
                })
                .catch(err => {
                    console.log(err.message)
                })
        } else {
            // Create new product
            const newProduct = {
                id: Math.max(...products.map(p => p.id), 0) + 1,
                ...formData,
                createdAt: new Date().toISOString().split('T')[0],
            };
            setProducts([...products, newProduct]);

            fetch(`/api/v1/shop`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    '_token': csrfToken,
                    'name': formData.name,
                    'type': formData.type,
                    'telegramChannelID': formData.channelId,
                    'telegramChannelLink': formData.telegramChannelLink,
                    'botID': parseInt(formData.botId, 10),
                    'active': formData.active,
                    'subscribeType': formData.subscriptionType,
                    'cost': formData.price,
                    'currencyID': parseInt(formData.currencyId, 10),
                    'paymentID': parseInt(formData.paymentProviderId, 10),
                }),
            })
                .then(res => res.json())
                .then(response => {
                    if (response.status === 'ok') {
                        toast.success(`Продукт "${formData.name}" создан`);
                        // window.href.reload()
                    }
                })
                .catch(err => {
                    console.log(err.message)
                })
        }
        setIsModalOpen(false);
    };

    const filteredProducts = products.filter(product => {
        const matchesSearch =
            product.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
            (product.botLink || '').toLowerCase().includes(searchTerm.toLowerCase()) ||
            (product.telegramChannelLink || '').toLowerCase().includes(searchTerm.toLowerCase());

        const matchesType = !filters.type || product.type === filters.type;
        const matchesActive = !filters.active ||
            (filters.active === 'active' && product.active) ||
            (filters.active === 'inactive' && !product.active);
        const matchesChannel = !filters.channel || String(product.channelId) === String(filters.channel);

        return matchesSearch && matchesType && matchesActive && matchesChannel;
    });

    const resetFilters = () => {
        setFilters({
            type: '',
            active: '',
            channel: '',
        });
    };

    return (
        <div style={{
            padding: '1.5rem'
        }}>
            <ShopHeader onOpenCreateModal={handleOpenCreateModal} />

            <div style={{
                backgroundColor: 'white',
                borderRadius: '0.5rem',
                border: '1px solid #e2e8f0',
                overflow: 'hidden',
                marginBottom: '1.5rem',
                boxShadow: '0 2px 4px rgba(0, 0, 0, 0.1)'
            }}>
                <div>
                    <SearchFilters
                        searchTerm={searchTerm}
                        setSearchTerm={setSearchTerm}
                        filters={filters}
                        setFilters={setFilters}
                        showFilters={showFilters}
                        setShowFilters={setShowFilters}
                        productTypes={apiData.productTypes}
                        channels={apiData.channels}
                        resetFilters={resetFilters}
                    />

                    <ProductsTable
                        filteredProducts={filteredProducts}
                        onEdit={handleOpenEditModal}
                        onDelete={handleDeleteProduct}
                        onToggleActive={handleToggleActive}
                        currencies={apiData.currencies}
                        channels={apiData.channels}
                        paymentProviders={apiData.paymentProviders}
                    />
                </div>
            </div>

            <ProductModal
                isOpen={isModalOpen}
                onClose={handleCloseModal}
                onSubmit={handleSubmitProduct}
                editingProduct={editingProduct}
                bots={apiData.bots}
                channels={apiData.channels}
                productTypes={apiData.productTypes}
                billTypes={apiData.billTypes}
                currencies={apiData.currencies}
                paymentProviders={apiData.paymentProviders}
            />
        </div>
    );
}
