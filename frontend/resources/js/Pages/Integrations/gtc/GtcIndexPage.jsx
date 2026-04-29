import {Table} from "./Table.jsx";
import {useState} from "react";
import {EditOffer} from "./EditOffer.jsx";
import {GtcPixelCreate} from "./GtcPixelCreate.jsx";
import styled from "styled-components";

const FooterButtonBlock = styled.div.attrs({
    className: 'mb-3'
})``

export function GtcIndexPage({data, csrfToken}) {
    const [offers, setOffers] = useState(data.offers);
    const [editingOffer, setEditingOffer] = useState(null);
    const [showEditModal, setShowEditModal] = useState(false);
    const [showCreateModal, setShowCreateModal] = useState(false);

    const deleteOffer = (offerId) => {
        fetch('/integration/gtc/' + offerId, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') deleteOfferFromCollection(offerId);
            })
            .catch(err => {
                console.log(err.message)
            })
    };

    const editOffer = (offerId) => {
        let offer = null;

        data.offers.map(function (item) {
            if (item.id === offerId) offer = item;
        });

        setEditingOffer(offer);
        setShowEditModal(true);
    };

    const updateOffer = (id, name, url) => {
        fetch('/integration/gtc/' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'name': name,
                'url': url,
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') location.reload();
            })
            .catch(err => {
                console.log(err.message)
            })
    };

    const deleteOfferFromCollection = (offerId) => {
        data.offers = data.offers.filter(function (item) {
            return item.id !== offerId;
        });

        setOffers(data.offers)
        setShowEditModal(false);
    };

    const closeEditForm = () => {
        setShowEditModal(false);
    }

    const closeCreateForm = () => {
        setShowCreateModal(false);
    }

    const createOffer = (name, url) => {
        fetch('/integration/gtc', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'name': name,
                'url': url,
            }),
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'ok') location.reload();
            })
            .catch(err => {
                console.log(err.message)
            })
    }

    return <>
        <Table offers={offers} deleteOffer={deleteOffer} editOffer={editOffer} />
        { showEditModal &&
            <EditOffer showForm={showEditModal} closeForm={closeEditForm} updateOffer={updateOffer} offer={editingOffer}/>
        }
        <GtcPixelCreate showForm={showCreateModal}
                        handleClose={closeCreateForm}
                        createOffer={createOffer} />

        <FooterButtonBlock>
            <button className="btn btn-info btn-sm" onClick={e => setShowCreateModal(true)}>Добавить оффер</button>
        </FooterButtonBlock>
    </>;
}