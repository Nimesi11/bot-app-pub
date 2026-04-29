import React from 'react';
import { Plus } from 'lucide-react';

const ShopHeader = ({ onOpenCreateModal }) => {
    return (
        <div style={{
            display: 'flex',
            justifyContent: 'space-between',
            alignItems: 'center',
            marginBottom: '1.5rem'
        }}>
            <h1 style={{
                fontSize: '1.5rem',
                fontWeight: '600'
            }}>
                Магазин
            </h1>
            <button
                onClick={onOpenCreateModal}
                style={{
                    display: 'flex',
                    alignItems: 'center',
                    gap: '0.5rem',
                    padding: '0.625rem 1rem',
                    backgroundColor: '#3b82f6',
                    color: 'white',
                    border: 'none',
                    borderRadius: '0.375rem',
                    fontSize: '0.875rem',
                    fontWeight: '500',
                    cursor: 'pointer'
                }}
            >
                <Plus size={16} />
                <span>Создать продукт</span>
            </button>
        </div>
    );
};

export default ShopHeader;
